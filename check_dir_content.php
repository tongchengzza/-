<?php
require 'vendor/autoload.php';

$pdo = new PDO('mysql:host=127.0.0.1;dbname=xinyue_search;charset=utf8mb4', 'root', 'Xinyue@2026!db');
$stmt = $pdo->prepare("SELECT conf_value FROM qf_conf WHERE conf_key='baidu_cookie'");
$stmt->execute();
$cookie = $stmt->fetch(PDO::FETCH_ASSOC)['conf_value'] ?? '';

$network = new \netdisk\pan\BaiduWork($cookie);
$bdstoken = $network->getBdstoken();
$network->setBdstoken($bdstoken);

// 检查这个目录里的内容
$path = '/百度转存目录';
echo "Checking contents of: $path\n";
$list = $network->getDirList($path);
if (is_numeric($list)) {
    echo "Error: $list (errno)\n";
} else {
    echo "Items inside: " . count($list) . "\n";
    foreach ($list as $f) {
        echo "  " . ($f['isdir'] ? '[DIR]' : '[FILE]') . " " . $f['server_filename'] . " - " . round(($f['size'] ?? 0) / (1024*1024), 2) . " MB\n";
    }
}
