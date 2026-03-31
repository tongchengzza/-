<?php
require 'vendor/autoload.php';

$pdo = new PDO('mysql:host=127.0.0.1;dbname=xinyue_search;charset=utf8mb4', 'root', 'Xinyue@2026!db');
$stmt = $pdo->prepare("SELECT conf_value FROM qf_conf WHERE conf_key='baidu_cookie'");
$stmt->execute();
$cookie = $stmt->fetch(PDO::FETCH_ASSOC)['conf_value'] ?? '';

$network = new \netdisk\pan\BaiduWork($cookie);
$bdstoken = $network->getBdstoken();
$network->setBdstoken($bdstoken);

// 获取根目录列表
$rootList = $network->getDirList('/');
echo "Remaining items:\n";
foreach ($rootList as $f) {
    echo "  " . ($f['isdir'] ? '[DIR]' : '[FILE]') . " " . $f['server_filename'] . "\n";
    echo "    Size: " . round(($f['size'] ?? 0) / (1024*1024), 2) . " MB\n";
    echo "    fs_id: " . ($f['fs_id'] ?? 'N/A') . "\n";
    echo "    path: " . ($f['path'] ?? 'N/A') . "\n";
}

// 尝试删除这个目录
$path = '/百度转存目录';
echo "\nTrying to delete: $path\n";
$result = $network->deleteFile($path);
echo "Delete result: " . ($result === 0 ? "SUCCESS" : "FAILED - errno: $result\n");

// 检查还有啥
$newList = $network->getDirList('/');
echo "\nRemaining after delete: " . (is_numeric($newList) ? $newList : count($newList)) . " items\n";
