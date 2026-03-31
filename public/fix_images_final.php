<?php
/**
 * 心悦搜索 - 使用简单数字命名的本地图片
 * 项目地址: D:\phpstudy_pro\WWW
 */

header('Content-Type: text/plain; charset=utf-8');

echo "心悦搜索 - 创建简单命名的本地图片\n";
echo str_repeat("=", 50) . "\n\n";

$imgDir = 'D:/phpstudy_pro/WWW/public/static/images';

// 删除旧文件
$files = glob($imgDir . '/*');
foreach ($files as $file) {
    if (is_file($file)) {
        unlink($file);
    }
}
echo "✓ 清理旧文件\n\n";

// 创建分类图片
echo "【1】创建分类图片\n";
$categories = [
    1 => ['name' => '短剧', 'color' => '#FF6B6B', 'text' => 'FFFFFF'],
    2 => ['name' => '电影', 'color' => '#4ECDC4', 'text' => 'FFFFFF'],
    3 => ['name' => '电视剧', 'color' => '#45B7D1', 'text' => 'FFFFFF'],
    4 => ['name' => '动漫', 'color' => '#96CEB4', 'text' => 'FFFFFF'],
    5 => ['name' => '综艺', 'color' => '#FFEAA7', 'text' => '333333'],
];

foreach ($categories as $id => $cat) {
    $svg = '<svg width="200" height="60" xmlns="http://www.w3.org/2000/svg"><rect width="200" height="60" fill="' . $cat['color'] . '" rx="8"/><text x="100" y="38" font-family="Arial" font-size="24" font-weight="bold" fill="#' . $cat['text'] . '" text-anchor="middle">' . $cat['name'] . '</text></svg>';
    file_put_contents($imgDir . '/cat_' . $id . '.svg', $svg);
    echo "✓ 分类 {$cat['name']} (cat_$id.svg)\n";
}

// 创建资源图片
echo "\n【2】创建资源图片\n";

$resources = [
    // 短剧 (1)
    ['id' => 1, 'title' => '我在八零年代当后妈', 'cat' => 1, 'color' => '#FF6B6B'],
    ['id' => 2, 'title' => '黑莲花上位手册', 'cat' => 1, 'color' => '#FF6B6B'],
    ['id' => 3, 'title' => '闪婚后傅先生马甲藏不住了', 'cat' => 1, 'color' => '#FF6B6B'],
    ['id' => 4, 'title' => '重生之我在AI世界当大佬', 'cat' => 1, 'color' => '#FF6B6B'],
    ['id' => 5, 'title' => '总裁的替身前妻', 'cat' => 1, 'color' => '#FF6B6B'],
    
    // 电影 (2)
    ['id' => 6, 'title' => '哪吒之魔童闹海', 'cat' => 2, 'color' => '#4ECDC4'],
    ['id' => 7, 'title' => '唐探1900', 'cat' => 2, 'color' => '#4ECDC4'],
    ['id' => 8, 'title' => '封神第二部：战火西岐', 'cat' => 2, 'color' => '#4ECDC4'],
    ['id' => 9, 'title' => '射雕英雄传：侠之大者', 'cat' => 2, 'color' => '#4ECDC4'],
    ['id' => 10, 'title' => '蛟龙行动', 'cat' => 2, 'color' => '#4ECDC4'],
    
    // 电视剧 (3)
    ['id' => 11, 'title' => '国色芳华', 'cat' => 3, 'color' => '#45B7D1'],
    ['id' => 12, 'title' => '白月梵星', 'cat' => 3, 'color' => '#45B7D1'],
    ['id' => 13, 'title' => '大奉打更人', 'cat' => 3, 'color' => '#45B7D1'],
    ['id' => 14, 'title' => '猎罪图鉴2', 'cat' => 3, 'color' => '#45B7D1'],
    ['id' => 15, 'title' => '九重紫', 'cat' => 3, 'color' => '#45B7D1'],
    
    // 动漫 (4)
    ['id' => 16, 'title' => '完美世界', 'cat' => 4, 'color' => '#96CEB4'],
    ['id' => 17, 'title' => '斗破苍穹年番', 'cat' => 4, 'color' => '#96CEB4'],
    ['id' => 18, 'title' => '仙逆', 'cat' => 4, 'color' => '#96CEB4'],
    ['id' => 19, 'title' => '凡人修仙传', 'cat' => 4, 'color' => '#96CEB4'],
    ['id' => 20, 'title' => '吞噬星空', 'cat' => 4, 'color' => '#96CEB4'],
    
    // 综艺 (5)
    ['id' => 21, 'title' => '奔跑吧·茶马古道篇', 'cat' => 5, 'color' => '#FFEAA7'],
    ['id' => 22, 'title' => '你好星期六', 'cat' => 5, 'color' => '#FFEAA7'],
    ['id' => 23, 'title' => '声生不息·大湾区季', 'cat' => 5, 'color' => '#FFEAA7'],
    ['id' => 24, 'title' => '现在就出发2', 'cat' => 5, 'color' => '#FFEAA7'],
    ['id' => 25, 'title' => '五十公里桃花坞4', 'cat' => 5, 'color' => '#FFEAA7'],
];

foreach ($resources as $res) {
    $shortTitle = mb_strlen($res['title']) > 6 ? mb_substr($res['title'], 0, 6) . '..' : $res['title'];
    $textColor = $res['cat'] == 5 ? '333333' : 'FFFFFF';
    
    $svg = '<svg width="300" height="400" xmlns="http://www.w3.org/2000/svg"><rect width="300" height="400" fill="' . $res['color'] . '" rx="12"/><rect x="20" y="20" width="260" height="280" fill="#FFFFFF" fill-opacity="0.2" rx="8"/><text x="150" y="140" font-family="Arial" font-size="24" font-weight="bold" fill="#' . $textColor . '" text-anchor="middle">' . $categories[$res['cat']]['name'] . '</text><text x="150" y="190" font-family="Arial" font-size="18" fill="#' . $textColor . '" text-anchor="middle">' . $shortTitle . '</text><rect x="80" y="320" width="140" height="40" fill="#FFFFFF" fill-opacity="0.3" rx="20"/><text x="150" y="348" font-family="Arial" font-size="14" fill="#' . $textColor . '" text-anchor="middle">点击查看</text></svg>';
    
    file_put_contents($imgDir . '/poster_' . $res['id'] . '.svg', $svg);
}
echo "✓ 共创建 " . count($resources) . " 张海报\n";

// 更新数据库
echo "\n【3】更新数据库\n";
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
foreach ($categories as $id => $cat) {
    $imagePath = '/static/images/cat_' . $id . '.svg';
    $stmt = $pdo->prepare("UPDATE qf_source_category SET image = ? WHERE source_category_id = ?");
    $stmt->execute([$imagePath, $id]);
    echo "✓ {$cat['name']} 分类图片已更新\n";
}

// 更新资源图片
$catMap = [
    1 => [55, 56, 57, 58, 59],  // 短剧
    2 => [60, 61, 62, 63, 64],  // 电影
    3 => [65, 66, 67, 68, 69],  // 电视剧
    4 => [70, 71, 72, 73, 74],  // 动漫
    5 => [75, 76, 77, 78, 79],  // 综艺
];

foreach ($catMap as $catId => $ids) {
    foreach ($ids as $index => $sourceId) {
        $posterId = ($catId - 1) * 5 + $index + 1;
        $imagePath = '/static/images/poster_' . $posterId . '.svg';
        $stmt = $pdo->prepare("UPDATE qf_source SET vod_pic = ? WHERE source_id = ?");
        $stmt->execute([$imagePath, $sourceId]);
    }
    echo "✓ " . $categories[$catId]['name'] . " 资源图片已更新\n";
}

// 重新生成缓存
echo "\n【4】重新生成缓存\n";
$cacheDir = 'D:/phpstudy_pro/WWW/runtime/api/cache';
if (!is_dir($cacheDir)) {
    mkdir($cacheDir, 0777, true);
}

$files = glob($cacheDir . '/*.cache');
foreach ($files as $file) {
    unlink($file);
}

foreach ($categories as $catId => $cat) {
    $sql = "SELECT source_id as id, title, vod_pic as src, create_time as time FROM qf_source WHERE source_category_id = $catId AND status = 1 AND is_delete = 0 AND is_time = 0 ORDER BY create_time DESC LIMIT 5";
    $stmt = $pdo->query($sql);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($items as $key => $item) {
        $items[$key]['times'] = substr($item['time'], 5, 5);
        unset($items[$key]['time']);
    }
    
    $cacheFile = $cacheDir . '/ranking_data_' . $cat['name'] . '.cache';
    file_put_contents($cacheFile, json_encode($items, JSON_UNESCAPED_UNICODE));
    echo "✓ {$cat['name']} 缓存: " . count($items) . " 条\n";
}

// 清理视图缓存
$tempDir = 'D:/phpstudy_pro/WWW/runtime/temp';
if (is_dir($tempDir)) {
    $files = glob($tempDir . '/*');
    foreach ($files as $file) {
        if (is_file($file)) {
            unlink($file);
        }
    }
}
echo "✓ 视图缓存已清理\n";

echo "\n" . str_repeat("=", 50) . "\n";
echo "✅ 完成！\n";
echo str_repeat("=", 50) . "\n";
echo "\n请访问: http://localhost/debug_images.php 测试\n";
echo "然后刷新: http://localhost/\n";
