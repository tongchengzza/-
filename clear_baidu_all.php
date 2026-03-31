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
if (is_numeric($rootList)) {
    echo "Error getting list: " . $rootList . "\n";
    exit;
}

echo "Total items in root: " . count($rootList) . "\n\n";

$deleted = 0;
$failed = 0;

foreach ($rootList as $file) {
    $path = '/' . $file['server_filename'];
    $type = $file['isdir'] ? '[DIR]' : '[FILE]';
    
    echo "Deleting $type $path... ";
    
    $result = $network->deleteFile($path);
    if ($result === 0) {
        echo "OK\n";
        $deleted++;
    } else {
        echo "FAILED (errno: $result)\n";
        $failed++;
    }
}

echo "\n========================================\n";
echo "Deleted: $deleted items\n";
echo "Failed: $failed items\n";

// 再次检查
$newList = $network->getDirList('/');
$remaining = is_numeric($newList) ? $newList : count($newList);
echo "Remaining items: $remaining\n";
