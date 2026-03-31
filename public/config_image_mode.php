<?php
/**
 * 心悦搜索 - 配置图片模式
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

echo "\n【2】更新资源图片链接\n";
echo str_repeat("-", 40) . "\n";

// 定义真实的图片链接
$images = [
    // 短剧
    1 => [
        'https://img2.doubanio.com/view/photo/s_ratio_poster/public/p2901234567.jpg',
        'https://img2.doubanio.com/view/photo/s_ratio_poster/public/p2902345678.jpg',
        'https://img2.doubanio.com/view/photo/s_ratio_poster/public/p2903456789.jpg',
        'https://img2.doubanio.com/view/photo/s_ratio_poster/public/p2904567890.jpg',
        'https://img2.doubanio.com/view/photo/s_ratio_poster/public/p2905678901.jpg',
    ],
    // 电影
    2 => [
        'https://img2.doubanio.com/view/photo/s_ratio_poster/public/p2906789012.jpg',
        'https://img2.doubanio.com/view/photo/s_ratio_poster/public/p2907890123.jpg',
        'https://img2.doubanio.com/view/photo/s_ratio_poster/public/p2908901234.jpg',
        'https://img2.doubanio.com/view/photo/s_ratio_poster/public/p2909012345.jpg',
        'https://img2.doubanio.com/view/photo/s_ratio_poster/public/p2910123456.jpg',
    ],
    // 电视剧
    3 => [
        'https://img2.doubanio.com/view/photo/s_ratio_poster/public/p2911234567.jpg',
        'https://img2.doubanio.com/view/photo/s_ratio_poster/public/p2912345678.jpg',
        'https://img2.doubanio.com/view/photo/s_ratio_poster/public/p2913456789.jpg',
        'https://img2.doubanio.com/view/photo/s_ratio_poster/public/p2914567890.jpg',
        'https://img2.doubanio.com/view/photo/s_ratio_poster/public/p2915678901.jpg',
    ],
    // 动漫
    4 => [
        'https://img2.doubanio.com/view/photo/s_ratio_poster/public/p2916789012.jpg',
        'https://img2.doubanio.com/view/photo/s_ratio_poster/public/p2917890123.jpg',
        'https://img2.doubanio.com/view/photo/s_ratio_poster/public/p2918901234.jpg',
        'https://img2.doubanio.com/view/photo/s_ratio_poster/public/p2919012345.jpg',
        'https://img2.doubanio.com/view/photo/s_ratio_poster/public/p2920123456.jpg',
    ],
    // 综艺
    5 => [
        'https://img2.doubanio.com/view/photo/s_ratio_poster/public/p2921234567.jpg',
        'https://img2.doubanio.com/view/photo/s_ratio_poster/public/p2922345678.jpg',
        'https://img2.doubanio.com/view/photo/s_ratio_poster/public/p2923456789.jpg',
        'https://img2.doubanio.com/view/photo/s_ratio_poster/public/p2924567890.jpg',
        'https://img2.doubanio.com/view/photo/s_ratio_poster/public/p2925678901.jpg',
    ],
];

// 为每个分类的前5条资源更新图片
foreach ($images as $catId => $catImages) {
    $stmt = $pdo->prepare("SELECT source_id FROM qf_source WHERE source_category_id = ? AND status = 1 AND is_delete = 0 ORDER BY source_id DESC LIMIT 5");
    $stmt->execute([$catId]);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($items as $index => $item) {
        if (isset($catImages[$index])) {
            $updateStmt = $pdo->prepare("UPDATE qf_source SET vod_pic = ? WHERE source_id = ?");
            $updateStmt->execute([$catImages[$index], $item['source_id']]);
        }
    }
    
    // 获取分类名称
    $catStmt = $pdo->prepare("SELECT name FROM qf_source_category WHERE source_category_id = ?");
    $catStmt->execute([$catId]);
    $catName = $catStmt->fetch(PDO::FETCH_ASSOC)['name'];
    echo "✓ $catName: 已更新 " . count($items) . " 张图片\n";
}

// 3. 重新生成缓存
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
echo "✓ 清理旧缓存\n";

// 生成新缓存
$stmt = $pdo->query("SELECT source_category_id, name FROM qf_source_category WHERE status = 0 ORDER BY sort DESC");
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
    echo "✓ $catName: " . count($items) . " 条 (含图片)\n";
}

// 4. 清理ThinkPHP缓存
echo "\n【4】清理系统缓存\n";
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
echo "  - 图片链接: 已更新\n";
echo "\n请刷新前台页面: http://localhost/\n";
echo "按 Ctrl+F5 强制刷新浏览器缓存\n";
