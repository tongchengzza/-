<?php
/**
 * 心悦搜索 - 创建带影视名称的SVG海报
 */

header('Content-Type: text/plain; charset=utf-8');

echo "创建影视海报图片\n";
echo str_repeat("=", 50) . "\n\n";

$imgDir = 'D:/phpstudy_pro/WWW/public/static/posters';
if (!is_dir($imgDir)) {
    mkdir($imgDir, 0777, true);
}

// 清理旧文件
$files = glob($imgDir . '/*');
foreach ($files as $file) {
    if (is_file($file)) {
        unlink($file);
    }
}
echo "✓ 清理旧文件\n\n";

// 影视数据
$movies = [
    // 短剧
    ['id' => 1, 'title' => '我在八零年代当后妈', 'cat' => '短剧', 'color' => '#FF6B6B'],
    ['id' => 2, 'title' => '黑莲花上位手册', 'cat' => '短剧', 'color' => '#FF6B6B'],
    ['id' => 3, 'title' => '闪婚后傅先生马甲', 'cat' => '短剧', 'color' => '#FF6B6B'],
    ['id' => 4, 'title' => '重生之我在AI世界', 'cat' => '短剧', 'color' => '#FF6B6B'],
    ['id' => 5, 'title' => '总裁的替身前妻', 'cat' => '短剧', 'color' => '#FF6B6B'],
    
    // 电影
    ['id' => 6, 'title' => '哪吒之魔童闹海', 'cat' => '电影', 'color' => '#4ECDC4'],
    ['id' => 7, 'title' => '唐探1900', 'cat' => '电影', 'color' => '#4ECDC4'],
    ['id' => 8, 'title' => '封神第二部', 'cat' => '电影', 'color' => '#4ECDC4'],
    ['id' => 9, 'title' => '射雕英雄传', 'cat' => '电影', 'color' => '#4ECDC4'],
    ['id' => 10, 'title' => '蛟龙行动', 'cat' => '电影', 'color' => '#4ECDC4'],
    
    // 电视剧
    ['id' => 11, 'title' => '国色芳华', 'cat' => '电视剧', 'color' => '#45B7D1'],
    ['id' => 12, 'title' => '白月梵星', 'cat' => '电视剧', 'color' => '#45B7D1'],
    ['id' => 13, 'title' => '大奉打更人', 'cat' => '电视剧', 'color' => '#45B7D1'],
    ['id' => 14, 'title' => '猎罪图鉴2', 'cat' => '电视剧', 'color' => '#45B7D1'],
    ['id' => 15, 'title' => '九重紫', 'cat' => '电视剧', 'color' => '#45B7D1'],
    
    // 动漫
    ['id' => 16, 'title' => '完美世界', 'cat' => '动漫', 'color' => '#96CEB4'],
    ['id' => 17, 'title' => '斗破苍穹年番', 'cat' => '动漫', 'color' => '#96CEB4'],
    ['id' => 18, 'title' => '仙逆', 'cat' => '动漫', 'color' => '#96CEB4'],
    ['id' => 19, 'title' => '凡人修仙传', 'cat' => '动漫', 'color' => '#96CEB4'],
    ['id' => 20, 'title' => '吞噬星空', 'cat' => '动漫', 'color' => '#96CEB4'],
    
    // 综艺
    ['id' => 21, 'title' => '奔跑吧茶马古道', 'cat' => '综艺', 'color' => '#FFEAA7'],
    ['id' => 22, 'title' => '你好星期六', 'cat' => '综艺', 'color' => '#FFEAA7'],
    ['id' => 23, 'title' => '声生不息', 'cat' => '综艺', 'color' => '#FFEAA7'],
    ['id' => 24, 'title' => '现在就出发2', 'cat' => '综艺', 'color' => '#FFEAA7'],
    ['id' => 25, 'title' => '五十公里桃花坞', 'cat' => '综艺', 'color' => '#FFEAA7'],
];

foreach ($movies as $movie) {
    $textColor = ($movie['cat'] == '综艺') ? '#333333' : '#FFFFFF';
    
    // 创建SVG
    $svg = '<svg width="300" height="400" xmlns="http://www.w3.org/2000/svg">
  <defs>
    <linearGradient id="grad" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" style="stop-color:' . $movie['color'] . ';stop-opacity:1" />
      <stop offset="100%" style="stop-color:' . $movie['color'] . ';stop-opacity:0.7" />
    </linearGradient>
  </defs>
  <rect width="300" height="400" fill="url(#grad)" rx="0"/>
  <rect x="0" y="0" width="300" height="400" fill="url(#grad)" rx="15"/>
  <rect x="20" y="20" width="260" height="280" fill="rgba(255,255,255,0.15)" rx="10"/>
  <text x="150" y="100" font-family="Arial" font-size="28" font-weight="bold" fill="' . $textColor . '" text-anchor="middle">' . $movie['cat'] . '</text>
  <text x="150" y="150" font-family="Arial" font-size="20" fill="' . $textColor . '" text-anchor="middle">热播推荐</text>
  <text x="150" y="200" font-family="Arial" font-size="18" fill="' . $textColor . '" text-anchor="middle">' . $movie['title'] . '</text>
  <rect x="80" y="320" width="140" height="45" fill="rgba(255,255,255,0.25)" rx="22"/>
  <text x="150" y="352" font-family="Arial" font-size="16" fill="' . $textColor . '" text-anchor="middle">点击查看▶</text>
  <circle cx="150" cy="90" r="30" fill="rgba(255,255,255,0.2)"/>
  <text x="150" y="98" font-family="Arial" font-size="24" fill="' . $textColor . '" text-anchor="middle">★</text>
</svg>';
    
    $filename = 'poster_' . $movie['id'] . '.svg';
    file_put_contents($imgDir . '/' . $filename, $svg);
    echo "✓ {$movie['title']}\n";
}

echo "\n更新数据库...\n";

$host = '127.0.0.1';
$port = '3306';
$dbname = 'xinyue_search';
$username = 'root';
$password = 'Xinyue@2026!db';

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    foreach ($movies as $movie) {
        $localPath = '/static/posters/poster_' . $movie['id'] . '.svg';
        $stmt = $pdo->prepare("UPDATE qf_source SET vod_pic = ? WHERE title = ? AND status = 1 AND is_delete = 0");
        $stmt->execute([$localPath, $movie['title']]);
    }
    
    echo "✓ 数据库更新完成\n";
    
} catch (PDOException $e) {
    echo "✗ 数据库错误: " . $e->getMessage() . "\n";
}

echo "\n" . str_repeat("=", 50) . "\n";
echo "✅ 完成！请刷新页面\n";
