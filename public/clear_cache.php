<?php
/**
 * 心悦搜索 - 刷新缓存并验证数据
 * 项目地址: D:\phpstudy_pro\WWW
 */

header('Content-Type: text/plain; charset=utf-8');

// 数据库配置
$host = '127.0.0.1';
$port = '3306';
$dbname = 'xinyue_search';
$username = 'root';
$password = 'Xinyue@2026!db';
$prefix = 'qf_';

// 连接数据库
try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✓ 数据库连接成功\n\n";
} catch (PDOException $e) {
    die("✗ 数据库连接失败: " . $e->getMessage() . "\n");
}

// 当前时间戳
$now = time();

// 统计数据
$stats = [
    'short' => 0,
    'movie' => 0,
    'tv' => 0,
    'anime' => 0,
    'variety' => 0,
];

// 1. 检查数据是否导入
echo "【1】检查导入的数据\n";
echo str_repeat("-", 40) . "\n";

$categories = [
    1 => '短剧',
    2 => '电影', 
    3 => '电视剧',
    4 => '动漫',
    5 => '综艺'
];

foreach ($categories as $id => $name) {
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM {$prefix}source WHERE source_category_id = ? AND status = 1 AND is_delete = 0");
    $stmt->execute([$id]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "{$name}: {$result['count']} 条\n";
}

// 显示最新导入的5条数据
echo "\n【2】最新导入的资源（前5条）\n";
echo str_repeat("-", 40) . "\n";

$stmt = $pdo->query("SELECT title, source_category_id, create_time FROM {$prefix}source ORDER BY source_id DESC LIMIT 5");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $catName = $categories[$row['source_category_id']] ?? '未知';
    $time = date('Y-m-d H:i:s', $row['create_time']);
    echo "[{$catName}] {$row['title']} ({$time})\n";
}

// 2. 清除ThinkPHP缓存
echo "\n【3】清除系统缓存\n";
echo str_repeat("-", 40) . "\n";

$cacheDirs = [
    'D:\phpstudy_pro\WWW\runtime\cache',
    'D:\phpstudy_pro\WWW\runtime\temp',
    'D:\phpstudy_pro\WWW\runtime\log',
];

foreach ($cacheDirs as $dir) {
    if (is_dir($dir)) {
        $files = glob($dir . '\*');
        $count = 0;
        foreach ($files as $file) {
            if (is_file($file)) {
                unlink($file);
                $count++;
            }
        }
        echo "✓ 清理 " . basename($dir) . ": {$count} 个文件\n";
    } else {
        echo "○ 目录不存在: " . basename($dir) . "\n";
    }
}

// 3. 检查是否有缓存文件需要删除
echo "\n【4】检查前台缓存\n";
echo str_repeat("-", 40) . "\n";

$publicCache = 'D:\phpstudy_pro\WWW\public\cache\';
if (is_dir($publicCache)) {
    $files = glob($publicCache . '*');
    $count = 0;
    foreach ($files as $file) {
        if (is_file($file)) {
            unlink($file);
            $count++;
        }
    }
    echo "✓ 清理前台缓存: {$count} 个文件\n";
} else {
    echo "○ 前台缓存目录不存在\n";
}

echo "\n" . str_repeat("=", 40) . "\n";
echo "✅ 缓存清理完成！\n";
echo str_repeat("=", 40) . "\n";
echo "\n项目地址: D:\phpstudy_pro\WWW\n";
echo "请刷新前台页面查看效果：\n";
echo "📍 http://localhost/\n";
echo "\n如果仍不显示，请尝试：\n";
echo "1. 按 Ctrl+F5 强制刷新浏览器\n";
echo "2. 清除浏览器缓存\n";
echo "3. 重启Web服务器\n";
