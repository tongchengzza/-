<?php
// 修复 ID 94 [倾爱] 的分享链接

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

$stmt = $pdo->prepare("SELECT source_id, title, url, code, my_url, my_code FROM qf_source WHERE source_id = 94");
$stmt->execute();
$item = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$item) {
    echo "资源不存在" . PHP_EOL;
    exit;
}

echo "处理: {$item['title']}" . PHP_EOL;

if ($item['my_code'] === '6666') {
    echo "已经是正确的分享链接，跳过" . PHP_EOL;
    exit;
}

$url = $item['url'];
$code = $item['code'];

if (!preg_match('/pan\.baidu\.com\/s\/([a-zA-Z0-9_-]+)/', $url, $matches)) {
    echo "链接格式不对" . PHP_EOL;
    exit;
}
$pwdId = $matches[1];

$network = new BaiduWork($cookie);
$bdstoken = $network->getBdstoken();
if (is_numeric($bdstoken)) {
    echo "获取bdstoken失败: $bdstoken" . PHP_EOL;
    exit;
}
$network->setBdstoken($bdstoken);

$linkUrl = 'https://pan.baidu.com/s/' . $pwdId;

if (!empty($code)) {
    $randsk = $network->verifyPassCode($linkUrl, $code);
    if (is_numeric($randsk)) {
        echo "验证提取码失败: $randsk" . PHP_EOL;
        exit;
    }
    $network->updateBdclnd($randsk);
}

$params = $network->getTransferParams($linkUrl);
if (is_numeric($params)) {
    echo "获取转存参数失败: $params" . PHP_EOL;
    exit;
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
    exit;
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
    echo "创建分享失败: $shareLink - 尝试不使用密码" . PHP_EOL;
    $shareLink = $network->createShare(implode(',', $fsIdList), 0, '');
    if (is_numeric($shareLink)) {
        echo "再次失败: $shareLink" . PHP_EOL;
        exit;
    }
    $shareCode = '';
}

if (empty($shareCode)) {
    $finalLink = $shareLink;
} else {
    $finalLink = $shareLink . '?pwd=' . $shareCode;
}

echo "新分享链接: $finalLink" . PHP_EOL;

// 更新数据库
$stmtUpdate = $pdo->prepare("UPDATE qf_source SET my_url=?, my_code=? WHERE source_id=?");
$stmtUpdate->execute([$finalLink, $shareCode, 94]);
echo "已更新数据库" . PHP_EOL;
?>