<?php
/**
 * 心悦搜索 - 正确更新本地图片到数据库
 * 项目地址: D:\phpstudy_pro\WWW
 */

header('Content-Type: text/plain; charset=utf-8');

echo "更新本地图片到数据库\n";
echo str_repeat("=", 50) . "\n\n";

$host = '127.0.0.1';
$port = '3306';
$dbname = 'xinyue_search';
$username = 'root';
$password = 'Xinyue@2026!db';

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("数据库连接失败\n");
}

// 分类ID映射
$catIds = [
    1 => '短剧',
    2 => '电影',
    3 => '电视剧',
    4 => '动漫',
    5 => '综艺'
];

echo "开始更新...\n\n";

// 为每个分类的最新5条资源更新图片
foreach ($catIds as $catId => $catName) {
    // 获取该分类的最新5条资源
    $stmt = $pdo->prepare("SELECT source_id, title FROM qf_source WHERE source_category_id = ? AND status = 1 AND is_delete = 0 ORDER BY source_id DESC LIMIT 5");
    $stmt->execute([$catId]);
    $resources = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "$catName:\n";
    
    foreach ($resources as $index => $resource) {
        // 计算poster编号 (短剧1-5, 电影6-10, 电视剧11-15, 动漫16-20, 综艺21-25)
        $posterNum = ($catId - 1) * 5 + ($index + 1);
        $localPath = '/static/posters/poster_' . $posterNum . '.svg';
        
        $updateStmt = $pdo->prepare("UPDATE qf_source SET vod_pic = ? WHERE source_id = ?");
        $updateStmt->execute([$localPath, $resource['source_id']]);
        
        echo "  ✓ {$resource['title']} -> poster_$posterNum.svg\n";
    }
    echo "\n";
}

echo str_repeat("=", 50) . "\n";
echo "✅ 更新完成！\n";
echo "请刷新页面: http://localhost/\n";
