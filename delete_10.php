<?php
require 'vendor/autoload.php';

// 用PDO直接查数据库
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

echo "Total items in root: " . count($rootList) . "\n";

// 只删除前10个目录
$count = 0;
foreach ($rootList as $file) {
    if ($count >= 10) break;
    if ($file['isdir'] != 1) continue; // 只删目录
    
    $path = '/' . $file['server_filename'];
    echo "Deleting [$count]: " . $path . "... ";
    
    $result = $network->deleteFile($path);
    if ($result === 0) {
        echo "OK\n";
        $count++;
    } else {
        echo "FAILED (errno: $result)\n";
    }
}

echo "\nDeleted $count items\n";

// 再次检查
$newList = $network->getDirList('/');
echo "Root directory now has " . count($newList) . " items\n";
