<?php
/**
 * 全自动转存脚本 - 使用项目内置的 BaiduWork 类
 */

require_once 'vendor/autoload.php';

use netdisk\pan\BaiduWork;

// 初始化 PDO
$pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=xinyue_search;charset=utf8mb4', 'root', 'Xinyue@2026!db');

function getConfig($pdo, $key) {
    $stmt = $pdo->prepare("SELECT conf_value FROM qf_conf WHERE conf_key = ?");
    $stmt->execute([$key]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row ? $row['conf_value'] : '';
}

// 网盘类型映射
function diskTypeToInt($diskType) {
    $map = [
        'quark' => 0,
        'baidu' => 2,
        'alipan' => 1,
        'uc' => 3,
        'thunder' => 4,
    ];
    return $map[$diskType] ?? 0;
}

class AutoTransfer
{
    private $pdo;
    private $baiduCookie;
    private $baiduFile;
    
    public function __construct($pdo)
    {
        $this->pdo = $pdo;
        $this->baiduCookie = getConfig($pdo, 'baidu_cookie');
        $this->baiduFile = getConfig($pdo, 'baidu_file');
    }
    
    public function searchAndTransfer($keyword, $diskType = 'baidu')
    {
        echo "========== 开始转存: $keyword ==========" . PHP_EOL;
        
        $results = $this->searchFromApi($keyword, $diskType);
        
        if (empty($results)) {
            echo "未找到任何资源" . PHP_EOL;
            return ['success' => 0, 'fail' => 0, 'results' => []];
        }
        
        echo "找到 " . count($results) . " 个资源" . PHP_EOL;
        
        $successCount = 0;
        $failCount = 0;
        $transferResults = [];
        
        foreach ($results as $item) {
            echo "--- 转存: {$item['title']} ---" . PHP_EOL;
            
            if ($this->isAlreadyTransferred($item['url'])) {
                echo "已转存过，跳过" . PHP_EOL;
                continue;
            }
            
            $res = $this->transferResource($item);
            
            if ($res['success']) {
                $this->saveToDatabase($item, $res['data']);
                $successCount++;
                $transferResults[] = [
                    'title' => $item['title'],
                    'url' => $res['data']['share_url'],
                    'code' => $res['data']['code']
                ];
                echo "✅ 转存成功: {$res['data']['share_url']}" . PHP_EOL;
            } else {
                $failCount++;
                echo "❌ 转存失败: {$res['message']}" . PHP_EOL;
            }
            
            sleep(2);
        }
        
        echo "========== 转存完成: 成功 $successCount, 失败 $failCount ==========" . PHP_EOL;
        
        return [
            'success' => $successCount,
            'fail' => $failCount,
            'results' => $transferResults
        ];
    }
    
    private function searchFromApi($keyword, $diskType = 'baidu')
    {
        $url = 'http://127.0.0.1/add.php?search=' . urlencode($keyword) . '&disk_type=' . $diskType;
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $response = curl_exec($ch);
        curl_close($ch);
        
        $data = json_decode($response, true);
        
        if ($data && isset($data['list_path']) && is_array($data['list_path'])) {
            return $data['list_path'];
        }
        return [];
    }
    
    private function isAlreadyTransferred($url)
    {
        $stmt = $this->pdo->prepare("SELECT source_id FROM qf_source WHERE url = ? AND is_user = 1 LIMIT 1");
        $stmt->execute([$url]);
        return $stmt->fetch() !== false;
    }
    
    private function transferResource($item)
    {
        $url = $item['url'];
        $code = $item['code'] ?? '';
        
        // 提取 pwd_id (share id)
        if (!preg_match('/pan\.baidu\.com\/s\/([a-zA-Z0-9_-]+)/', $url, $matches)) {
            return ['success' => false, 'message' => '链接格式不正确'];
        }
        $pwdId = $matches[1];
        
        // 使用 BaiduWork 类转存
        $network = new BaiduWork($this->baiduCookie);
        
        // 获取 bdstoken
        $bdstoken = $network->getBdstoken();
        if (is_numeric($bdstoken)) {
            return ['success' => false, 'message' => $network->getErrorMessage($bdstoken)];
        }
        $network->setBdstoken($bdstoken);
        
        // 完整URL
        $linkUrl = 'https://pan.baidu.com/s/' . $pwdId;
        
        // 验证提取码
        if (!empty($code)) {
            $randsk = $network->verifyPassCode($linkUrl, $code);
            if (is_numeric($randsk)) {
                return ['success' => false, 'message' => $network->getErrorMessage($randsk)];
            }
            $network->updateBdclnd($randsk);
        }
        
        // 获取转存参数
        $transferParams = $network->getTransferParams($linkUrl);
        if (is_numeric($transferParams)) {
            return ['success' => false, 'message' => $network->getErrorMessage($transferParams)];
        }
        
        list($shareId, $userId, $fsIds, $fileNames, $isDirs) = $transferParams;
        
        // 检查目录
        $folderName = !empty($this->baiduFile) ? $this->baiduFile : '/默认转存文件';
        
        $dirList = $network->getDirList($folderName);
        if (is_numeric($dirList)) {
            $createResult = $network->createDir($folderName);
            if ($createResult !== 0) {
                return ['success' => false, 'message' => $network->getErrorMessage($createResult)];
            }
        }
        
        // 执行转存
        $transferResult = $network->transferFile([$shareId, $userId, $fsIds], $folderName);
        if ($transferResult !== 0) {
            return ['success' => false, 'message' => $network->getErrorMessage($transferResult)];
        }
        
        // 获取转存后的文件
        $dirList = $network->getDirList('/' . $folderName);
        if (is_numeric($dirList)) {
            return ['success' => false, 'message' => '转存后获取文件列表失败'];
        }
        
        $targetFiles = [];
        $fsIdList = [];
        $filePaths = [];
        
        foreach ($dirList as $file) {
            if (in_array($file['server_filename'], $fileNames)) {
                $targetFiles[] = $file;
                $fsIdList[] = $file['fs_id'];
                $filePaths[] = '/' . $folderName . '/' . $file['server_filename'];
            }
        }
        
        if (empty($targetFiles)) {
            return ['success' => false, 'message' => '分享失败，找不到刚转存的文件'];
        }
        
        // 创建分享
        $shareLink = $network->createShare(implode(',', $fsIdList), 0, '6666');
        
        if (is_numeric($shareLink)) {
            return ['success' => false, 'message' => $network->getErrorMessage($shareLink)];
        }
        
        $shareLink = $shareLink . '?pwd=6666';
        
        return [
            'success' => true,
            'data' => [
                'share_url' => $shareLink,
                'code' => '6666',
                'title' => $fileNames[0] ?? '未知'
            ]
        ];
    }
    
    private function saveToDatabase($item, $transferData)
    {
        $diskTypeInt = diskTypeToInt($item['disk_type'] ?? 'baidu');
        
        $stmt = $this->pdo->prepare("
            INSERT INTO qf_source (title, url, code, is_user, my_url, my_code, is_type, status, create_time, update_time)
            VALUES (?, ?, ?, 1, ?, ?, ?, 1, ?, ?)
        ");
        
        $now = time();
        $stmt->execute([
            $item['title'],
            $item['url'],
            $item['code'] ?? '',
            $transferData['share_url'] ?? '',
            $transferData['code'] ?? '',
            $diskTypeInt,
            $now,
            $now
        ]);
        
        echo "💾 已保存到数据库，ID: " . $this->pdo->lastInsertId() . PHP_EOL;
    }
}

// 运行
if (php_sapi_name() === 'cli' && isset($argv[1])) {
    $keyword = $argv[1];
    $diskType = $argv[2] ?? 'baidu';
    
    $auto = new AutoTransfer($pdo);
    $result = $auto->searchAndTransfer($keyword, $diskType);
    
    echo PHP_EOL . "最终结果: " . json_encode($result, JSON_UNESCAPED_UNICODE) . PHP_EOL;
} else {
    echo "使用方法: php auto_transfer.php <关键词> [网盘类型]" . PHP_EOL;
    echo "示例: php auto_transfer.php 速度与激情 baidu" . PHP_EOL;
}
?>