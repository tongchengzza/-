<?php
/**
 * 批量下载随机图片作为临时占位符
 */

header('Content-Type: text/plain; charset=utf-8');

echo "批量下载随机图片\n";
echo str_repeat("=", 50) . "\n\n";

$imgDir = 'D:/phpstudy_pro/WWW/public/static/posters';

// 使用picsum随机图片（每次URL不同）
$success = 0;
$failed = 0;

for ($i = 1; $i <= 25; $i++) {
    // 使用不同的随机ID
    $randomId = 800 + $i;  // 800-824
    $url = "https://picsum.photos/id/{$randomId}/300/400.jpg";
    $filename = "poster_{$i}.jpg";
    $filepath = $imgDir . '/' . $filename;
    
    echo "[$i/25] 下载 poster_$i.jpg ... ";
    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 20);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36');
    
    $data = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($code == 200 && strlen($data) > 1000) {
        file_put_contents($filepath, $data);
        echo "✓ 成功 (" . round(strlen($data)/1024) . " KB)\n";
        $success++;
    } else {
        echo "✗ 失败 (HTTP: $code)\n";
        $failed++;
    }
    
    usleep(200000); // 延迟
}

echo "\n" . str_repeat("=", 50) . "\n";
echo "下载完成: 成功 $success, 失败 $failed\n";
echo str_repeat("=", 50) . "\n";

// 更新数据库使用jpg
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
    echo "✓ 分类 $catId 更新完成\n";
}

echo "\n✅ 全部完成！\n";
echo "请刷新页面: http://localhost/\n";
