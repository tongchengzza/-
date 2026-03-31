<?php
/**
 * 心悦搜索 - 尝试使用其他图片源
 * 项目地址: D:\phpstudy_pro\WWW
 */

header('Content-Type: text/plain; charset=utf-8');

echo "检查图片显示情况\n";
echo str_repeat("=", 50) . "\n\n";

$host = '127.0.0.1';
$port = '3306';
$dbname = 'xinyue_search';
$username = 'root';
$password = 'Xinyue@2026!db';

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $username, $password);
} catch (PDOException $e) {
    die("数据库连接失败");
}

// 检查数据库中的图片路径
echo "当前数据库中的图片:\n\n";

$stmt = $pdo->query("SELECT source_category_id, title, vod_pic FROM qf_source WHERE status = 1 AND is_delete = 0 ORDER BY source_category_id, source_id LIMIT 25");
$images = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($images as $img) {
    echo "[{$img['source_category_id']}] {$img['title']}\n";
    echo "    图片: {$img['vod_pic']}\n\n";
}

// 检查本地文件
echo "\n本地图片文件:\n";
$imgDir = 'D:/phpstudy_pro/WWW/public/static/posters';
if (is_dir($imgDir)) {
    $files = glob($imgDir . '/*');
    echo "共 " . count($files) . " 个文件\n";
    foreach ($files as $file) {
        echo "  - " . basename($file) . " (" . filesize($file) . " bytes)\n";
    }
}

echo "\n" . str_repeat("=", 50) . "\n";
echo "请访问 http://localhost/ 查看图片显示情况\n";
