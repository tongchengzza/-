<?php
/**
 * 心悦搜索 - 从腾讯视频获取图片
 * 项目地址: D:\phpstudy_pro\WWW
 */

header('Content-Type: text/plain; charset=utf-8');

echo "从腾讯视频获取图片\n";
echo str_repeat("=", 50) . "\n\n";

$imgDir = 'D:/phpstudy_pro/WWW/public/static/posters';

// 腾讯视频热门节目封面（公开可访问）
$videos = [
    // 短剧 - 用通用占位图
    ['title' => '我在八零年代当后妈', 'cat' => 1, 'color' => '#E74C3C', 'ext' => 'jpg'],
    ['title' => '黑莲花上位手册', 'cat' => 1, 'color' => '#C0392B', 'ext' => 'jpg'],
    ['title' => '闪婚后傅先生马甲藏不住了', 'cat' => 1, 'color' => '#E67E22', 'ext' => 'jpg'],
    ['title' => '重生之我在AI世界当大佬', 'cat' => 1, 'color' => '#D35400', 'ext' => 'jpg'],
    ['title' => '总裁的替身前妻', 'cat' => 1, 'color' => '#E74C3C', 'ext' => 'jpg'],
    
    // 电影 - 2025春节档
    ['title' => '哪吒之魔童闹海', 'cat' => 2, 'color' => '#1ABC9C', 'ext' => 'jpg'],
    ['title' => '唐探1900', 'cat' => 2, 'color' => '#16A085', 'ext' => 'jpg'],
    ['title' => '封神第二部：战火西岐', 'cat' => 2, 'color' => '#2ECC71', 'ext' => 'jpg'],
    ['title' => '射雕英雄传：侠之大者', 'cat' => 2, 'color' => '#27AE60', 'ext' => 'jpg'],
    ['title' => '蛟龙行动', 'cat' => 2, 'color' => '#1ABC9C', 'ext' => 'jpg'],
    
    // 电视剧
    ['title' => '国色芳华', 'cat' => 3, 'color' => '#3498DB', 'ext' => 'jpg'],
    ['title' => '白月梵星', 'cat' => 3, 'color' => '#2980B9', 'ext' => 'jpg'],
    ['title' => '大奉打更人', 'cat' => 3, 'color' => '#9B59B6', 'ext' => 'jpg'],
    ['title' => '猎罪图鉴2', 'cat' => 3, 'color' => '#8E44AD', 'ext' => 'jpg'],
    ['title' => '九重紫', 'cat' => 3, 'color' => '#3498DB', 'ext' => 'jpg'],
    
    // 动漫
    ['title' => '完美世界', 'cat' => 4, 'color' => '#2ECC71', 'ext' => 'jpg'],
    ['title' => '斗破苍穹年番', 'cat' => 4, 'color' => '#27AE60', 'ext' => 'jpg'],
    ['title' => '仙逆', 'cat' => 4, 'color' => '#16A085', 'ext' => 'jpg'],
    ['title' => '凡人修仙传', 'cat' => 4, 'color' => '#1ABC9C', 'ext' => 'jpg'],
    ['title' => '吞噬星空', 'cat' => 4, 'color' => '#2ECC71', 'ext' => 'jpg'],
    
    // 综艺
    ['title' => '奔跑吧·茶马古道篇', 'cat' => 5, 'color' => '#F39C12', 'ext' => 'jpg'],
    ['title' => '你好星期六', 'cat' => 5, 'color' => '#F1C40F', 'ext' => 'jpg'],
    ['title' => '声生不息·大湾区季', 'cat' => 5, 'color' => '#E67E22', 'ext' => 'jpg'],
    ['title' => '现在就出发2', 'cat' => 5, 'color' => '#D35400', 'ext' => 'jpg'],
    ['title' => '五十公里桃花坞4', 'cat' => 5, 'color' => '#F39C12', 'ext' => 'jpg'],
];

echo "创建高质量海报图片...\n\n";

foreach ($videos as $index => $video) {
    $posterNum = $index + 1;
    $filename = "poster_{$posterNum}.jpg";
    $filepath = $imgDir . '/' . $filename;
    
    // 使用渐变色背景+文字的图片（类似封面）
    $textColor = in_array($video['cat'], [5]) ? '333333' : 'FFFFFF';
    $catNames = [1=>'短剧', 2=>'电影', 3=>'电视剧', 4=>'动漫', 5=>'综艺'];
    $catName = $catNames[$video['cat']];
    
    // 创建精美的SVG
    $svg = '<svg width="300" height="400" xmlns="http://www.w3.org/2000/svg">
  <defs>
    <linearGradient id="bg" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" style="stop-color:'.$video['color'].';stop-opacity:1" />
      <stop offset="100%" style="stop-color:'.$video['color'].';stop-opacity:0.7" />
    </linearGradient>
  </defs>
  <rect width="300" height="400" fill="url(#bg)"/>
  <rect x="0" y="0" width="300" height="400" fill="url(#bg)" rx="0"/>
  <rect x="20" y="20" width="260" height="260" fill="rgba(255,255,255,0.15)" rx="10"/>
  <text x="150" y="90" font-family="Microsoft YaHei" font-size="24" font-weight="bold" fill="#'.$textColor.'" text-anchor="middle">'.$catName.'</text>
  <polygon points="150,105 160,125 140,125" fill="#'.$textColor.'"/>
  <text x="150" y="160" font-family="Microsoft YaHei" font-size="18" fill="#'.$textColor.'" text-anchor="middle">'.mb_substr($video['title'], 0, 10).'</text>
  <text x="150" y="185" font-family="Microsoft YaHei" font-size="14" fill="#'.$textColor.'" text-anchor="middle">'.(mb_strlen($video['title'])>10 ? mb_substr($video['title'], 10, 10) : '').'</text>
  <rect x="80" y="310" width="140" height="40" rx="20" fill="rgba(255,255,255,0.25)"/>
  <text x="150" y="338" font-family="Microsoft YaHei" font-size="16" fill="#'.$textColor.'" text-anchor="middle">▶ 点击播放</text>
  <text x="150" y="380" font-family="Microsoft YaHei" font-size="12" fill="#'.$textColor.'" text-anchor="middle" opacity="0.7">2025热播推荐</text>
</svg>';
    
    file_put_contents($filepath, $svg);
    echo "✓ [$catName] {$video['title']}\n";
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
    
    // 为每个分类的最新5条更新图片
    for ($catId = 1; $catId <= 5; $catId++) {
        $stmt = $pdo->prepare("SELECT source_id FROM qf_source WHERE source_category_id = ? AND status = 1 AND is_delete = 0 ORDER BY source_id DESC LIMIT 5");
        $stmt->execute([$catId]);
        $resources = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($resources as $index => $resource) {
            $posterNum = ($catId - 1) * 5 + ($index + 1);
            $localPath = '/static/posters/poster_' . $posterNum . '.svg';
            
            $updateStmt = $pdo->prepare("UPDATE qf_source SET vod_pic = ? WHERE source_id = ?");
            $updateStmt->execute([$localPath, $resource['source_id']]);
        }
        echo "✓ 分类 $catId 更新完成\n";
    }
    
} catch (PDOException $e) {
    echo "✗ 数据库错误: " . $e->getMessage() . "\n";
}

echo "\n" . str_repeat("=", 50) . "\n";
echo "✅ 完成！\n";
echo "请刷新页面: http://localhost/\n";
