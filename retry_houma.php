<?php
// 重新转存"后妈"资源，修复分享链接

require_once 'vendor/autoload.php';
use netdisk\pan\BaiduWork;

$pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=xinyue_search;charset=utf8mb4', 'root', 'Xinyue@2026!db');

// 获取配置
$stmt = $pdo->prepare("SELECT conf_value FROM qf_conf WHERE conf_key = 'baidu_cookie'");
$stmt->execute();
$cookie = $stmt->fetch(PDO::FETCH_ASSOC)['conf_value'] ?? '';

$stmt = $pdo->prepare("SELECT conf_value FROM qf_conf WHERE conf_key = 'baidu_file'");
$stmt->execute();
$folderName = $stmt->fetch(PDO::FETCH_ASSOC)['conf_value'] ?: '/';

// 获取需要修复的"后妈"资源（原始链接和我的一样的）
$stmt = $pdo->query("SELECT source_id, title, url, code FROM qf_source WHERE is_user=1 AND title LIKE '%后妈%' AND my_url = url");
$resources = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "找到 " . count($resources) . " 个需要修复的资源" . PHP_EOL;

foreach ($resources as $item) {
    echo "--- 处理: {$item['title']} ---" . PHP_EOL;
    
    $url = $item['url'];
    $code = $item['code'];
    
    if (!preg_match('/pan\.baidu\.com\/s\/([a-zA-Z0-9_-]+)/', $url, $matches)) {
        echo "链接格式不对" . PHP_EOL;
        continue;
    }
    $pwdId = $matches[1];
    
    $network = new BaiduWork($cookie);
    $bdstoken = $network->getBdstoken();
    if (is_numeric($bdstoken)) {
        echo "获取bdstoken失败: $bdstoken" . PHP_EOL;
        continue;
    }
    $network->setBdstoken($bdstoken);
    
    $linkUrl = 'https://pan.baidu.com/s/' . $pwdId;
    
    if (!empty($code)) {
        $randsk = $network->verifyPassCode($linkUrl, $code);
        if (is_numeric($randsk)) {
            echo "验证提取码失败: $randsk" . PHP_EOL;
            continue;
        }
        $network->updateBdclnd($randsk);
    }
    
    $params = $network->getTransferParams($linkUrl);
    if (is_numeric($params)) {
        echo "获取转存参数失败: $params" . PHP_EOL;
        continue;
    }
    
    list($shareId, $userId, $fsIds, $fileNames) = $params;
    
    // 检查目录
    $dirList = $network->getDirList($folderName);
    if (is_numeric($dirList)) {
        $network->createDir($folderName);
    }
    
    // 转存
    $res = $network->transferFile([$shareId, $userId, $fsIds], $folderName);
    if ($res !== 0) {
        echo "转存失败: $res" . PHP_EOL;
        continue;
    }
    echo "转存成功！" . PHP_EOL;
    
    // 获取文件列表
    $dirList = $network->getDirList('/' . $folderName);
    $fsIdList = [];
    if (!is_numeric($dirList)) {
        foreach ($dirList as $file) {
            if (in_array($file['server_filename'], $fileNames)) {
                $fsIdList[] = $file['fs_id'];
            }
        }
    }
    if (empty($fsIdList)) {
        $fsIdList = $fsIds;
    }
    
    // 创建分享
    $shareCode = '6666';
    $shareLink = $network->createShare(implode(',', $fsIdList), 0, $shareCode);
    
    if (is_numeric($shareLink)) {
        echo "创建分享失败: $shareLink" . PHP_EOL;
        // 再试一次不用密码
        $shareLink = $network->createShare(implode(',', $fsIdList), 0, '');
        if (is_numeric($shareLink)) {
            echo "再次失败: $shareLink" . PHP_EOL;
            continue;
        }
        $shareCode = '';
    }
    
    if (empty($shareCode)) {
        $finalLink = $shareLink;
    } else {
        $finalLink = $shareLink . '?pwd=' . $shareCode;
    }
    
    echo "分享链接: $finalLink" . PHP_EOL;
    
    // 更新数据库
    $stmtUpdate = $pdo->prepare("UPDATE qf_source SET my_url=?, my_code=? WHERE source_id=?");
    $stmtUpdate->execute([$finalLink, $shareCode, $item['source_id']]);
    echo "已更新数据库 ID: {$item['source_id']}" . PHP_EOL;
    
    sleep(2);
}

echo "完成！" . PHP_EOL;
?>