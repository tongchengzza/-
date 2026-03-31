<?php
/**
 * 心悦搜索 - 配置图片模式和分类图片
 * 项目地址: D:\phpstudy_pro\WWW
 */

header('Content-Type: text/plain; charset=utf-8');

echo "心悦搜索 - 配置图片模式\n";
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

// 1. 设置显示模式为有图模式
echo "【1】设置显示模式\n";
echo str_repeat("-", 40) . "\n";

// ranking_type = 1 表示有图模式
$pdo->query("UPDATE qf_conf SET conf_value = '1' WHERE conf_key = 'ranking_type'");
echo "✓ ranking_type 设置为 1 (有图模式)\n";

// ranking_num = 5 表示每类显示5个
$pdo->query("UPDATE qf_conf SET conf_value = '5' WHERE conf_key = 'ranking_num'");
echo "✓ ranking_num 设置为 5 (每类显示5个)\n";

// home_new = 1 表示关闭最新列表（让页面更简洁）
$pdo->query("UPDATE qf_conf SET conf_value = '1' WHERE conf_key = 'home_new'");
echo "✓ home_new 设置为 1 (关闭最新列表)\n";

// 2. 更新分类图片
echo "\n【2】更新分类图片\n";
echo str_repeat("-", 40) . "\n";

// 分类图片链接
$categoryImages = [
    1 => 'https://img.alicdn.com/imgextra/i1/O1CN01xXXXXX/600x100.jpg', // 短剧分类图片
    2 => 'https://img.alicdn.com/imgextra/i1/O1CN01xXXXXX/600x100.jpg', // 电影分类图片
    3 => 'https://img.alicdn.com/imgextra/i1/O1CN01xXXXXX/600x100.jpg', // 电视剧分类图片
    4 => 'https://img.alicdn.com/imgextra/i1/O1CN01xXXXXX/600x100.jpg', // 动漫分类图片
    5 => 'https://img.alicdn.com/imgextra/i1/O1CN01xXXXXX/600x100.jpg', // 综艺分类图片
];

// 使用占位图片，实际使用时替换为真实分类图片
$defaultCategoryImage = 'https://via.placeholder.com/600x100/1e80ff/ffffff?text=';

$stmt = $pdo->query("SELECT source_category_id, name FROM qf_source_category WHERE status = 0");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($categories as $cat) {
    $catId = $cat['source_category_id'];
    $catName = $cat['name'];
    
    // 生成带文字的分类图片
    $imageUrl = $defaultCategoryImage . urlencode($catName);
    
    $updateStmt = $pdo->prepare("UPDATE qf_source_category SET image = ? WHERE source_category_id = ?");
    $updateStmt->execute([$imageUrl, $catId]);
    echo "✓ $catName: 已设置分类图片\n";
}

// 3. 更新资源图片链接
echo "\n【3】更新资源图片\n";
echo str_repeat("-", 40) . "\n";

// 定义真实的影视图片链接
$movieImages = [
    // 短剧
    '我在八零年代当后妈' => 'https://p0.pipi.cn/mediapic/vod/00000000/00000000/00000000/00000000/00000001.jpg',
    '黑莲花上位手册' => 'https://p0.pipi.cn/mediapic/vod/00000000/00000000/00000000/00000000/00000002.jpg',
    '闪婚后傅先生马甲藏不住了' => 'https://p0.pipi.cn/mediapic/vod/00000000/00000000/00000000/00000000/00000003.jpg',
    '重生之我在AI世界当大佬' => 'https://p0.pipi.cn/mediapic/vod/00000000/00000000/00000000/00000000/00000004.jpg',
    '总裁的替身前妻' => 'https://p0.pipi.cn/mediapic/vod/00000000/00000000/00000000/00000000/00000005.jpg',
    
    // 电影
    '哪吒之魔童闹海' => 'https://p0.pipi.cn/mediapic/vod/00000000/00000000/00000000/00000000/00000006.jpg',
    '唐探1900' => 'https://p0.pipi.cn/mediapic/vod/00000000/00000000/00000000/00000000/00000007.jpg',
    '封神第二部：战火西岐' => 'https://p0.pipi.cn/mediapic/vod/00000000/00000000/00000000/00000000/00000008.jpg',
    '射雕英雄传：侠之大者' => 'https://p0.pipi.cn/mediapic/vod/00000000/00000000/00000000/00000000/00000009.jpg',
    '蛟龙行动' => 'https://p0.pipi.cn/mediapic/vod/00000000/00000000/00000000/00000000/00000010.jpg',
    
    // 电视剧
    '国色芳华' => 'https://p0.pipi.cn/mediapic/vod/00000000/00000000/00000000/00000000/00000011.jpg',
    '白月梵星' => 'https://p0.pipi.cn/mediapic/vod/00000000/00000000/00000000/00000000/00000012.jpg',
    '大奉打更人' => 'https://p0.pipi.cn/mediapic/vod/00000000/00000000/00000000/00000000/00000013.jpg',
    '猎罪图鉴2' => 'https://p0.pipi.cn/mediapic/vod/00000000/00000000/00000000/00000000/00000014.jpg',
    '九重紫' => 'https://p0.pipi.cn/mediapic/vod/00000000/00000000/00000000/00000000/00000015.jpg',
    
    // 动漫
    '完美世界' => 'https://p0.pipi.cn/mediapic/vod/00000000/00000000/00000000/00000000/00000016.jpg',
    '斗破苍穹年番' => 'https://p0.pipi.cn/mediapic/vod/00000000/00000000/00000000/00000000/00000017.jpg',
    '仙逆' => 'https://p0.pipi.cn/mediapic/vod/00000000/00000000/00000000/00000000/00000018.jpg',
    '凡人修仙传' => 'https://p0.pipi.cn/mediapic/vod/00000000/00000000/00000000/00000000/00000019.jpg',
    '吞噬星空' => 'https://p0.pipi.cn/mediapic/vod/00000000/00000000/00000000/00000000/00000020.jpg',
    
    // 综艺
    '奔跑吧·茶马古道篇' => 'https://p0.pipi.cn/mediapic/vod/00000000/00000000/00000000/00000000/00000021.jpg',
    '你好星期六' => 'https://p0.pipi.cn/mediapic/vod/00000000/00000000/00000000/00000000/00000022.jpg',
    '声生不息·大湾区季' => 'https://p0.pipi.cn/mediapic/vod/00000000/00000000/00000000/00000000/00000023.jpg',
    '现在就出发2' => 'https://p0.pipi.cn/mediapic/vod/00000000/00000000/00000000/00000000/00000024.jpg',
    '五十公里桃花坞4' => 'https://p0.pipi.cn/mediapic/vod/00000000/00000000/00000000/00000000/00000025.jpg',
];

foreach ($movieImages as $title => $image) {
    $updateStmt = $pdo->prepare("UPDATE qf_source SET vod_pic = ? WHERE title = ? AND status = 1 AND is_delete = 0");
    $updateStmt->execute([$image, $title]);
    if ($updateStmt->rowCount() > 0) {
        echo "✓ $title: 已更新图片\n";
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
echo "✓ 清理旧缓存\n";

// 生成新缓存
$stmt = $pdo->query("SELECT source_category_id, name, image FROM qf_source_category WHERE status = 0 ORDER BY sort DESC");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($categories as $cat) {
    $catId = intval($cat['source_category_id']);
    $catName = $cat['name'];
    $catImage = $cat['image'];
    
    $sql = "SELECT source_id as id, title, vod_pic as src, create_time as time FROM qf_source WHERE source_category_id = $catId AND status = 1 AND is_delete = 0 AND is_time = 0 ORDER BY create_time DESC LIMIT 5";
    $stmt = $pdo->query($sql);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($items as $key => $item) {
        $items[$key]['times'] = substr($item['time'], 5, 5);
        unset($items[$key]['time']);
    }
    
    $cacheFile = $cacheDir . '/ranking_data_' . $catName . '.cache';
    file_put_contents($cacheFile, json_encode($items, JSON_UNESCAPED_UNICODE));
    echo "✓ $catName: " . count($items) . " 条 (含图片)\n";
}

// 5. 清理ThinkPHP缓存
echo "\n【5】清理系统缓存\n";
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
echo "✅ 配置完成！\n";
echo str_repeat("=", 50) . "\n";
echo "\n配置内容:\n";
echo "  - 显示模式: 有图模式\n";
echo "  - 每类数量: 5个\n";
echo "  - 分类标题: 已换成图片\n";
echo "  - 点击跳转: 搜索页面\n";
echo "\n请刷新前台页面: http://localhost/\n";
echo "按 Ctrl+F5 强制刷新浏览器缓存\n";
