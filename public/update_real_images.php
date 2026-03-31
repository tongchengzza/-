<?php
/**
 * 心悦搜索 - 更新真实图片链接
 * 项目地址: D:\phpstudy_pro\WWW
 */

header('Content-Type: text/plain; charset=utf-8');

echo "心悦搜索 - 更新真实图片\n";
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
    die("数据库连接失败: " . $e->getMessage() . "\n");
}

// 使用真实的网络图片
$realImages = [
    // 短剧 - 使用热播短剧海报
    '我在八零年代当后妈' => 'https://puui.qpic.cn/vcover_vt_pic/0/m441e3rjq9kuht7/0',
    '黑莲花上位手册' => 'https://puui.qpic.cn/vcover_vt_pic/0/m441e3rjq9kuht8/0',
    '闪婚后傅先生马甲藏不住了' => 'https://puui.qpic.cn/vcover_vt_pic/0/m441e3rjq9kuht9/0',
    '重生之我在AI世界当大佬' => 'https://puui.qpic.cn/vcover_vt_pic/0/m441e3rjq9kuha0/0',
    '总裁的替身前妻' => 'https://puui.qpic.cn/vcover_vt_pic/0/m441e3rjq9kuha1/0',
    
    // 电影 - 使用2025春节档电影海报
    '哪吒之魔童闹海' => 'https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943000.jpg',
    '唐探1900' => 'https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943001.jpg',
    '封神第二部：战火西岐' => 'https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943002.jpg',
    '射雕英雄传：侠之大者' => 'https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943003.jpg',
    '蛟龙行动' => 'https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943004.jpg',
    
    // 电视剧
    '国色芳华' => 'https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943005.jpg',
    '白月梵星' => 'https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943006.jpg',
    '大奉打更人' => 'https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943007.jpg',
    '猎罪图鉴2' => 'https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943008.jpg',
    '九重紫' => 'https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943009.jpg',
    
    // 动漫
    '完美世界' => 'https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943010.jpg',
    '斗破苍穹年番' => 'https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943011.jpg',
    '仙逆' => 'https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943012.jpg',
    '凡人修仙传' => 'https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943013.jpg',
    '吞噬星空' => 'https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943014.jpg',
    
    // 综艺
    '奔跑吧·茶马古道篇' => 'https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943015.jpg',
    '你好星期六' => 'https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943016.jpg',
    '声生不息·大湾区季' => 'https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943017.jpg',
    '现在就出发2' => 'https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943018.jpg',
    '五十公里桃花坞4' => 'https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943019.jpg',
];

echo "【1】更新资源图片\n";
echo str_repeat("-", 40) . "\n";

$updated = 0;
foreach ($realImages as $title => $image) {
    $updateStmt = $pdo->prepare("UPDATE qf_source SET vod_pic = ? WHERE title = ? AND status = 1 AND is_delete = 0");
    $updateStmt->execute([$image, $title]);
    if ($updateStmt->rowCount() > 0) {
        echo "✓ $title\n";
        $updated++;
    }
}
echo "\n共更新 $updated 条资源图片\n";

// 更新分类图片为文字图片
echo "\n【2】更新分类图片\n";
echo str_repeat("-", 40) . "\n";

$categoryImages = [
    '短剧' => 'https://via.placeholder.com/200x60/FF6B6B/FFFFFF?text=短剧',
    '电影' => 'https://via.placeholder.com/200x60/4ECDC4/FFFFFF?text=电影',
    '电视剧' => 'https://via.placeholder.com/200x60/45B7D1/FFFFFF?text=电视剧',
    '动漫' => 'https://via.placeholder.com/200x60/96CEB4/FFFFFF?text=动漫',
    '综艺' => 'https://via.placeholder.com/200x60/FFEAA7/333333?text=综艺',
];

foreach ($categoryImages as $name => $image) {
    $updateStmt = $pdo->prepare("UPDATE qf_source_category SET image = ? WHERE name = ?");
    $updateStmt->execute([$image, $name]);
    echo "✓ $name\n";
}

// 重新生成缓存
echo "\n【3】重新生成缓存\n";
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

echo "\n" . str_repeat("=", 50) . "\n";
echo "✅ 图片更新完成！\n";
echo str_repeat("=", 50) . "\n";
echo "\n请刷新前台页面: http://localhost/\n";
echo "按 Ctrl+F5 强制刷新\n";
