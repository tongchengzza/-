<?php
/**
 * 使用Unsplash/其他开放图库的图片
 */

header('Content-Type: text/plain; charset=utf-8');

echo "尝试从开放图库下载图片\n";
echo str_repeat("=", 50) . "\n\n";

$imgDir = 'D:/phpstudy_pro/WWW/public/static/posters';

// 使用一些公开可访问的图片
// 这些是示例图片URL
$images = [
    // 短剧 - 红色主题
    ['id' => 1, 'url' => 'https://images.unsplash.com/photo-1512070679635-db4f01a1681e?w=300&h=400&fit=crop'],
    ['id' => 2, 'url' => 'https://images.unsplash.com/photo-1536440136628-849c177e76a1?w=300&h=400&fit=crop'],
    ['id' => 3, 'url' => 'https://images.unsplash.com/photo-1485846234645-a62644f84728?w=300&h=400&fit=crop'],
    ['id' => 4, 'url' => 'https://images.unsplash.com/photo-1440404653325-ab127d49abc1?w=300&h=400&fit=crop'],
    ['id' => 5, 'url' => 'https://images.unsplash.com/photo-1478720568477-152d9b164e26?w=300&h=400&fit=crop'],
    
    // 电影 - 青色
    ['id' => 6, 'url' => 'https://images.unsplash.com/photo-1535016120720-40c6874c3b13?w=300&h=400&fit=crop'],
    ['id' => 7, 'url' => 'https://images.unsplash.com/photo-1536440136628-849c177e76a1?w=300&h=400&fit=crop'],
    ['id' => 8, 'url' => 'https://images.unsplash.com/photo-1512070679635-db4f01a1681e?w=300&h=400&fit=crop'],
    ['id' => 9, 'url' => 'https://images.unsplash.com/photo-1440404653325-ab127d49abc1?w=300&h=400&fit=crop'],
    ['id' => 10, 'url' => 'https://images.unsplash.com/photo-1485846234645-a62644f84728?w=300&h=400&fit=crop'],
    
    // 电视剧 - 蓝色
    ['id' => 11, 'url' => 'https://images.unsplash.com/photo-1517604931442-71053e683e1f?w=300&h=400&fit=crop'],
    ['id' => 12, 'url' => 'https://images.unsplash.com/photo-1535016120720-40c6874c3b13?w=300&h=400&fit=crop'],
    ['id' => 13, 'url' => 'https://images.unsplash.com/photo-1478720568477-152d9b164e26?w=300&h=400&fit=crop'],
    ['id' => 14, 'url' => 'https://images.unsplash.com/photo-1512070679635-db4f01a1681e?w=300&h=400&fit=crop'],
    ['id' => 15, 'url' => 'https://images.unsplash.com/photo-1536440136628-849c177e76a1?w=300&h=400&fit=crop'],
    
    // 动漫 - 绿色
    ['id' => 16, 'url' => 'https://images.unsplash.com/photo-1509347528160-9a9e33742cd4?w=300&h=400&fit=crop'],
    ['id' => 17, 'url' => 'https://images.unsplash.com/photo-1517604931442-71053e683e1f?w=300&h=400&fit=crop'],
    ['id' => 18, 'url' => 'https://images.unsplash.com/photo-1535016120720-40c6874c3b13?w=300&h=400&fit=crop'],
    ['id' => 19, 'url' => 'https://images.unsplash.com/photo-1440404653325-ab127d49abc1?w=300&h=400&fit=crop'],
    ['id' => 20, 'url' => 'https://images.unsplash.com/photo-1485846234645-a62644f84728?w=300&h=400&fit=crop'],
    
    // 综艺 - 黄色
    ['id' => 21, 'url' => 'https://images.unsplash.com/photo-1492691527719-9d1e07e534b4?w=300&h=400&fit=crop'],
    ['id' => 22, 'url' => 'https://images.unsplash.com/photo-1509347528160-9a9e33742cd4?w=300&h=400&fit=crop'],
    ['id' => 23, 'url' => 'https://images.unsplash.com/photo-1517604931442-71053e683e1f?w=300&h=400&fit=crop'],
    ['id' => 24, 'url' => 'https://images.unsplash.com/photo-1478720568477-152d9b164e26?w=300&h=400&fit=crop'],
    ['id' => 25, 'url' => 'https://images.unsplash.com/photo-1512070679635-db4f01a1681e?w=300&h=400&fit=crop'],
];

$success = 0;
$failed = 0;

foreach ($images as $img) {
    $filepath = $imgDir . '/poster_' . $img['id'] . '.jpg';
    
    echo "下载 poster_{$img['id']}.jpg ... ";
    
    $ch = curl_init($img['url']);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 20);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0');
    
    $data = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($code == 200 && strlen($data) > 1000) {
        file_put_contents($filepath, $data);
        echo "✓ (" . round(strlen($data)/1024) . " KB)\n";
        $success++;
    } else {
        echo "✗ (HTTP: $code)\n";
        $failed++;
    }
    
    usleep(200000);
}

echo "\n结果: 成功 $success, 失败 $failed\n";

// 更新数据库
$host = '127.0.0.1';
$port = '3306';
$dbname = 'xinyue_search';
$username = 'root';
$password = 'Xinyue@2026!db';

$pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $username, $password);

echo "\n更新数据库...\n";
for ($catId = 1; $catId <= 5; $catId++) {
    $stmt = $pdo->prepare("SELECT source_id FROM qf_source WHERE source_category_id = ? AND status = 1 AND is_delete = 0 ORDER BY source_id DESC LIMIT 5");
    $stmt->execute([$catId]);
    $resources = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($resources as $index => $resource) {
        $posterNum = ($catId - 1) * 5 + ($index + 1);
        $path = '/static/posters/poster_' . $posterNum . '.jpg';
        
        $update = $pdo->prepare("UPDATE qf_source SET vod_pic = ? WHERE source_id = ?");
        $update->execute([$path, $resource['source_id']]);
    }
    echo "✓ 分类 $catId 完成\n";
}

echo "\n✅ 完成! 请刷新 http://localhost/\n";
