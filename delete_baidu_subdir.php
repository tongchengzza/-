<?php
require 'vendor/autoload.php';

$pdo = new PDO('mysql:host=127.0.0.1;dbname=xinyue_search;charset=utf8mb4', 'root', 'Xinyue@2026!db');
$stmt = $pdo->prepare("SELECT conf_value FROM qf_conf WHERE conf_key='baidu_cookie'");
$stmt->execute();
$cookie = $stmt->fetch(PDO::FETCH_ASSOC)['conf_value'] ?? '';

$network = new \netdisk\pan\BaiduWork($cookie);
$bdstoken = $network->getBdstoken();
$network->setBdstoken($bdstoken);

// 递归删除函数
function deleteRecursive($network, $path, &$deleted, &$failed) {
    // 获取目录内容
    $list = $network->getDirList($path);
    if (!is_numeric($list)) {
        foreach ($list as $item) {
            $itemPath = $path . '/' . $item['server_filename'];
            if ($item['isdir'] == 1) {
                deleteRecursive($network, $itemPath, $deleted, $failed);
            } else {
                // 删除文件
                $result = $network->deleteFile($itemPath);
                if ($result === 0) {
                    $deleted++;
                    echo "  [FILE] " . $item['server_filename'] . " - DELETED\n";
                } else {
                    $failed++;
                    echo "  [FILE] " . $item['server_filename'] . " - FAILED ($result)\n";
                }
            }
        }
    }
    
    // 删除空目录本身
    $result = $network->deleteFile($path);
    if ($result === 0) {
        echo "[DIR] $path - DELETED\n";
    } else {
        echo "[DIR] $path - FAILED to delete ($result)\n";
    }
}

// 开始删除 /百度转存目录
$path = '/百度转存目录';
echo "Starting recursive delete of: $path\n\n";

$deleted = 0;
$failed = 0;

deleteRecursive($network, $path, $deleted, $failed);

echo "\n========================================\n";
echo "Files deleted: $deleted\n";
echo "Files failed: $failed\n";

// 检查根目录还剩什么
$rootList = $network->getDirList('/');
echo "Root directory now has: " . (is_numeric($rootList) ? $rootList : count($rootList)) . " items\n";
