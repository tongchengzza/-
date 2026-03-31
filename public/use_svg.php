<?php
/**
 * 确保使用SVG图片
 */

header('Content-Type: text/plain; charset=utf-8');

$host = '127.0.0.1';
$port = '3306';
$dbname = 'xinyue_search';
$username = 'root';
$password = 'Xinyue@2026!db';

$pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $username, $password);

echo "更新为SVG图片格式\n";
echo "====================\n\n";

// 为每个分类更新
for ($catId = 1; $catId <= 5; $catId++) {
    $stmt = $pdo->prepare("SELECT source_id FROM qf_source WHERE source_category_id = ? AND status = 1 AND is_delete = 0 ORDER BY source_id DESC LIMIT 5");
    $stmt->execute([$catId]);
    $resources = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $catNames = [1=>'短剧', 2=>'电影', 3=>'电视剧', 4=>'动漫', 5=>'综艺'];
    echo "{$catNames[$catId]}: ";
    
    foreach ($resources as $index => $resource) {
        $posterNum = ($catId - 1) * 5 + ($index + 1);
        $path = '/static/posters/poster_' . $posterNum . '.svg';
        
        $update = $pdo->prepare("UPDATE qf_source SET vod_pic = ? WHERE source_id = ?");
        $update->execute([$path, $resource['source_id']]);
    }
    echo "✓ 已更新\n";
}

echo "\n完成！请刷新 http://localhost/ 查看\n";
