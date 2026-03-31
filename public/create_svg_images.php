<?php
/**
 * 心悦搜索 - 创建本地SVG占位图片
 * 项目地址: D:\phpstudy_pro\WWW
 */

header('Content-Type: text/plain; charset=utf-8');

echo "心悦搜索 - 创建本地SVG占位图片\n";
echo str_repeat("=", 50) . "\n\n";

$imgDir = 'D:/phpstudy_pro/WWW/public/static/images';

// 创建分类标题SVG图片
$categories = [
    ['name' => '短剧', 'color' => '#FF6B6B', 'textColor' => '#FFFFFF'],
    ['name' => '电影', 'color' => '#4ECDC4', 'textColor' => '#FFFFFF'],
    ['name' => '电视剧', 'color' => '#45B7D1', 'textColor' => '#FFFFFF'],
    ['name' => '动漫', 'color' => '#96CEB4', 'textColor' => '#FFFFFF'],
    ['name' => '综艺', 'color' => '#FFEAA7', 'textColor' => '#333333'],
];

echo "【1】创建分类标题图片\n";
echo str_repeat("-", 40) . "\n";

foreach ($categories as $cat) {
    $svg = <<<SVG
<svg width="200" height="60" xmlns="http://www.w3.org/2000/svg">
  <rect width="200" height="60" fill="{$cat['color']}" rx="8"/>
  <text x="100" y="38" font-family="Arial, sans-serif" font-size="24" font-weight="bold" fill="{$cat['textColor']}" text-anchor="middle">{$cat['name']}</text>
</svg>
SVG;
    
    file_put_contents($imgDir . '/category_' . $cat['name'] . '.svg', $svg);
    echo "✓ {$cat['name']} 分类图片已创建\n";
}

// 创建资源海报SVG图片
echo "\n【2】创建资源海报图片\n";
echo str_repeat("-", 40) . "\n";

$resources = [
    // 短剧
    ['title' => '我在八零年代当后妈', 'cat' => '短剧', 'color' => '#FF6B6B'],
    ['title' => '黑莲花上位手册', 'cat' => '短剧', 'color' => '#FF6B6B'],
    ['title' => '闪婚后傅先生马甲藏不住了', 'cat' => '短剧', 'color' => '#FF6B6B'],
    ['title' => '重生之我在AI世界当大佬', 'cat' => '短剧', 'color' => '#FF6B6B'],
    ['title' => '总裁的替身前妻', 'cat' => '短剧', 'color' => '#FF6B6B'],
    
    // 电影
    ['title' => '哪吒之魔童闹海', 'cat' => '电影', 'color' => '#4ECDC4'],
    ['title' => '唐探1900', 'cat' => '电影', 'color' => '#4ECDC4'],
    ['title' => '封神第二部：战火西岐', 'cat' => '电影', 'color' => '#4ECDC4'],
    ['title' => '射雕英雄传：侠之大者', 'cat' => '电影', 'color' => '#4ECDC4'],
    ['title' => '蛟龙行动', 'cat' => '电影', 'color' => '#4ECDC4'],
    
    // 电视剧
    ['title' => '国色芳华', 'cat' => '电视剧', 'color' => '#45B7D1'],
    ['title' => '白月梵星', 'cat' => '电视剧', 'color' => '#45B7D1'],
    ['title' => '大奉打更人', 'cat' => '电视剧', 'color' => '#45B7D1'],
    ['title' => '猎罪图鉴2', 'cat' => '电视剧', 'color' => '#45B7D1'],
    ['title' => '九重紫', 'cat' => '电视剧', 'color' => '#45B7D1'],
    
    // 动漫
    ['title' => '完美世界', 'cat' => '动漫', 'color' => '#96CEB4'],
    ['title' => '斗破苍穹年番', 'cat' => '动漫', 'color' => '#96CEB4'],
    ['title' => '仙逆', 'cat' => '动漫', 'color' => '#96CEB4'],
    ['title' => '凡人修仙传', 'cat' => '动漫', 'color' => '#96CEB4'],
    ['title' => '吞噬星空', 'cat' => '动漫', 'color' => '#96CEB4'],
    
    // 综艺
    ['title' => '奔跑吧·茶马古道篇', 'cat' => '综艺', 'color' => '#FFEAA7'],
    ['title' => '你好星期六', 'cat' => '综艺', 'color' => '#FFEAA7'],
    ['title' => '声生不息·大湾区季', 'cat' => '综艺', 'color' => '#FFEAA7'],
    ['title' => '现在就出发2', 'cat' => '综艺', 'color' => '#FFEAA7'],
    ['title' => '五十公里桃花坞4', 'cat' => '综艺', 'color' => '#FFEAA7'],
];

foreach ($resources as $res) {
    // 缩短标题以适应图片
    $shortTitle = mb_strlen($res['title']) > 8 ? mb_substr($res['title'], 0, 8) . '...' : $res['title'];
    $textColor = $res['cat'] == '综艺' ? '#333333' : '#FFFFFF';
    
    $svg = <<<SVG
<svg width="300" height="400" xmlns="http://www.w3.org/2000/svg">
  <rect width="300" height="400" fill="{$res['color']}" rx="12"/>
  <rect x="20" y="20" width="260" height="280" fill="#FFFFFF" fill-opacity="0.2" rx="8"/>
  <text x="150" y="150" font-family="Arial, sans-serif" font-size="28" font-weight="bold" fill="{$textColor}" text-anchor="middle">{$res['cat']}</text>
  <text x="150" y="200" font-family="Arial, sans-serif" font-size="20" fill="{$textColor}" text-anchor="middle">{$shortTitle}</text>
  <rect x="80" y="320" width="140" height="40" fill="#FFFFFF" fill-opacity="0.3" rx="20"/>
  <text x="150" y="348" font-family="Arial, sans-serif" font-size="16" fill="{$textColor}" text-anchor="middle">点击查看</text>
</svg>
SVG;
    
    $filename = 'poster_' . md5($res['title']) . '.svg';
    file_put_contents($imgDir . '/' . $filename, $svg);
}

echo "✓ 共创建 " . count($resources) . " 张资源海报\n";

// 3. 更新数据库使用本地图片
echo "\n【3】更新数据库使用本地图片\n";
echo str_repeat("-", 40) . "\n";

$host = '127.0.0.1';
$port = '3306';
$dbname = 'xinyue_search';
$username = 'root';
$password = 'Xinyue@2026!db';

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("数据库连接失败: " . $e->getMessage() . "\n");
}

// 更新分类图片
foreach ($categories as $cat) {
    $imagePath = '/static/images/category_' . $cat['name'] . '.svg';
    $stmt = $pdo->prepare("UPDATE qf_source_category SET image = ? WHERE name = ?");
    $stmt->execute([$imagePath, $cat['name']]);
    echo "✓ {$cat['name']} 分类图片已更新\n";
}

// 更新资源图片
foreach ($resources as $res) {
    $imagePath = '/static/images/poster_' . md5($res['title']) . '.svg';
    $stmt = $pdo->prepare("UPDATE qf_source SET vod_pic = ? WHERE title = ? AND status = 1 AND is_delete = 0");
    $stmt->execute([$imagePath, $res['title']]);
    if ($stmt->rowCount() > 0) {
        echo "✓ {$res['title']}\n";
    }
}

// 4. 重新生成缓存
echo "\n【4】重新生成缓存\n";
echo str_repeat("-", 40) . "\n";

$cacheDir = 'D:/phpstudy_pro/WWW/runtime/api/cache';
if (!is_dir($cacheDir)) {
    mkdir($cacheDir, 0777, true);
}

// 清理旧缓存
$files = glob($cacheDir . '/*.cache');
foreach ($files as $file) {
    unlink($file);
}

// 生成新缓存
$stmt = $pdo->query("SELECT source_category_id, name, image FROM qf_source_category WHERE status = 0 ORDER BY sort DESC");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($categories as $cat) {
    $catId = intval($cat['source_category_id']);
    $catName = $cat['name'];
    
    $sql = "SELECT source_id as id, title, vod_pic as src, create_time as time FROM qf_source WHERE source_category_id = $catId AND status = 1 AND is_delete = 0 AND is_time = 0 ORDER BY create_time DESC LIMIT 5";
    $stmt = $pdo->query($sql);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($items as $key => $item) {
        $items[$key]['times'] = substr($item['time'], 5, 5);
        unset($items[$key]['time']);
    }
    
    $cacheFile = $cacheDir . '/ranking_data_' . $catName . '.cache';
    file_put_contents($cacheFile, json_encode($items, JSON_UNESCAPED_UNICODE));
    echo "✓ $catName: " . count($items) . " 条\n";
}

// 5. 清理视图缓存
echo "\n【5】清理视图缓存\n";
echo str_repeat("-", 40) . "\n";

$tempDir = 'D:/phpstudy_pro/WWW/runtime/temp';
if (is_dir($tempDir)) {
    $files = glob($tempDir . '/*');
    $count = 0;
    foreach ($files as $file) {
        if (is_file($file)) {
            unlink($file);
            $count++;
        }
    }
    echo "✓ 清理视图缓存: $count 个文件\n";
}

echo "\n" . str_repeat("=", 50) . "\n";
echo "✅ 本地图片创建完成！\n";
echo str_repeat("=", 50) . "\n";
echo "\n图片位置: /public/static/images/\n";
echo "分类图片: category_xxx.svg\n";
echo "资源海报: poster_xxx.svg\n";
echo "\n请刷新前台: http://localhost/\n";
echo "按 Ctrl+F5 强制刷新\n";
