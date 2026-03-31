<?php
/**
 * 心悦搜索 - 创建带影视名称的精美海报
 * 项目地址: D:\phpstudy_pro\WWW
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

// 影视数据 - 使用更精美的SVG设计
$movies = [
    // 短剧 (红色系)
    ['id' => 1, 'title' => '我在八零年代当后妈', 'cat' => '短剧', 'color' => '#E74C3C'],
    ['id' => 2, 'title' => '黑莲花上位手册', 'cat' => '短剧', 'color' => '#C0392B'],
    ['id' => 3, 'title' => '闪婚后傅先生马甲藏不住', 'cat' => '短剧', 'color' => '#E67E22'],
    ['id' => 4, 'title' => '重生之我在AI世界当大佬', 'cat' => '短剧', 'color' => '#D35400'],
    ['id' => 5, 'title' => '总裁的替身前妻', 'cat' => '短剧', 'color' => '#E74C3C'],
    
    // 电影 (青色系)
    ['id' => 6, 'title' => '哪吒之魔童闹海', 'cat' => '电影', 'color' => '#1ABC9C'],
    ['id' => 7, 'title' => '唐探1900', 'cat' => '电影', 'color' => '#16A085'],
    ['id' => 8, 'title' => '封神第二部战火西岐', 'cat' => '电影', 'color' => '#2ECC71'],
    ['id' => 9, 'title' => '射雕英雄传侠之大者', 'cat' => '电影', 'color' => '#27AE60'],
    ['id' => 10, 'title' => '蛟龙行动', 'cat' => '电影', 'color' => '#1ABC9C'],
    
    // 电视剧 (蓝色系)
    ['id' => 11, 'title' => '国色芳华', 'cat' => '电视剧', 'color' => '#3498DB'],
    ['id' => 12, 'title' => '白月梵星', 'cat' => '电视剧', 'color' => '#2980B9'],
    ['id' => 13, 'title' => '大奉打更人', 'cat' => '电视剧', 'color' => '#9B59B6'],
    ['id' => 14, 'title' => '猎罪图鉴2', 'cat' => '电视剧', 'color' => '#8E44AD'],
    ['id' => 15, 'title' => '九重紫', 'cat' => '电视剧', 'color' => '#3498DB'],
    
    // 动漫 (绿色系)
    ['id' => 16, 'title' => '完美世界', 'cat' => '动漫', 'color' => '#2ECC71'],
    ['id' => 17, 'title' => '斗破苍穹年番', 'cat' => '动漫', 'color' => '#27AE60'],
    ['id' => 18, 'title' => '仙逆', 'cat' => '动漫', 'color' => '#16A085'],
    ['id' => 19, 'title' => '凡人修仙传', 'cat' => '动漫', 'color' => '#1ABC9C'],
    ['id' => 20, 'title' => '吞噬星空', 'cat' => '动漫', 'color' => '#2ECC71'],
    
    // 综艺 (黄色系)
    ['id' => 21, 'title' => '奔跑吧茶马古道篇', 'cat' => '综艺', 'color' => '#F39C12'],
    ['id' => 22, 'title' => '你好星期六', 'cat' => '综艺', 'color' => '#F1C40F'],
    ['id' => 23, 'title' => '声生不息大湾区季', 'cat' => '综艺', 'color' => '#E67E22'],
    ['id' => 24, 'title' => '现在就出发2', 'cat' => '综艺', 'color' => '#D35400'],
    ['id' => 25, 'title' => '五十公里桃花坞4', 'cat' => '综艺', 'color' => '#F39C12'],
];

foreach ($movies as $movie) {
    $textColor = in_array($movie['cat'], ['综艺']) ? '#333333' : '#FFFFFF';
    
    // 创建精美的SVG海报
    $svg = '<svg width="300" height="400" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
  <defs>
    <linearGradient id="bg' . $movie['id'] . '" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" style="stop-color:' . $movie['color'] . ';stop-opacity:1" />
      <stop offset="100%" style="stop-color:' . $movie['color'] . ';stop-opacity:0.6" />
    </linearGradient>
    <linearGradient id="glass' . $movie['id'] . '" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" style="stop-color:#ffffff;stop-opacity:0.3" />
      <stop offset="100%" style="stop-color:#ffffff;stop-opacity:0.1" />
    </linearGradient>
  </defs>
  <rect width="300" height="400" fill="url(#bg' . $movie['id'] . ')"/>
  <rect x="0" y="0" width="300" height="400" fill="url(#bg' . $movie['id'] . ')" rx="0" ry="0"/>
  <rect x="15" y="15" width="270" height="270" fill="url(#glass' . $movie['id'] . ')" rx="12" ry="12"/>
  <text x="150" y="80" font-family="Microsoft YaHei, Arial" font-size="22" font-weight="bold" fill="' . $textColor . '" text-anchor="middle">' . $movie['cat'] . '</text>
  <polygon points="150,95 158,110 142,110" fill="' . $textColor . '" opacity="0.8"/>
  <text x="150" y="140" font-family="Microsoft YaHei, Arial" font-size="32" font-weight="bold" fill="' . $textColor . '" text-anchor="middle">' . $movie['title'] . '</text>
  <rect x="80" y="300" width="140" height="40" rx="20" ry="20" fill="rgba(255,255,255,0.2)"/>
  <text x="150" y="328" font-family="Microsoft YaHei, Arial" font-size="16" fill="' . $textColor . '" text-anchor="middle">▶ 点击观看</text>
  <text x="150" y="380" font-family="Microsoft YaHei, Arial" font-size="12" fill="' . $textColor . '" text-anchor="middle" opacity="0.7">2025热播</text>
</svg>';
    
    $filename = 'poster_' . $movie['id'] . '.svg';
    file_put_contents($imgDir . '/' . $filename, $svg);
    echo "✓ [{$movie['cat']}] {$movie['title']}\n";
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
        
        // 模糊匹配标题
        $likeTitle = '%' . substr($movie['title'], 0, 4) . '%';
        $stmt = $pdo->prepare("UPDATE qf_source SET vod_pic = ? WHERE title LIKE ? AND source_category_id = ? AND status = 1 AND is_delete = 0");
        $stmt->execute([$localPath, $likeTitle, $movie['id'] <= 5 ? 1 : ($movie['id'] <= 10 ? 2 : ($movie['id'] <= 15 ? 3 : ($movie['id'] <= 20 ? 4 : 5)))]);
        
        if ($stmt->rowCount() > 0) {
            echo "✓ 更新: {$movie['title']}\n";
        }
    }
    
} catch (PDOException $e) {
    echo "✗ 数据库错误: " . $e->getMessage() . "\n";
}

echo "\n" . str_repeat("=", 50) . "\n";
echo "✅ 完成！\n";
echo "请刷新页面: http://localhost/\n";
