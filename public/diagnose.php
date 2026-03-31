<?php
/**
 * 心悦搜索 - 诊断工具
 * 项目地址: D:\phpstudy_pro\WWW
 */

header('Content-Type: text/plain; charset=utf-8');

echo "心悦搜索 - 诊断工具\n";
echo "项目地址: D:\phpstudy_pro\WWW\n";
echo str_repeat("=", 50) . "\n\n";

// 数据库配置
$host = '127.0.0.1';
$port = '3306';
$dbname = 'xinyue_search';
$username = 'root';
$password = 'Xinyue@2026!db';

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("✗ 数据库连接失败: " . $e->getMessage() . "\n");
}

// 1. 检查数据库中的资源
echo "【1】数据库中的资源统计\n";
echo str_repeat("-", 40) . "\n";

$stmt = $pdo->query("SELECT sc.name, COUNT(s.source_id) as count FROM qf_source_category sc LEFT JOIN qf_source s ON sc.source_category_id = s.source_category_id AND s.status = 1 AND s.is_delete = 0 GROUP BY sc.source_category_id, sc.name ORDER BY sc.sort DESC");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo $row['name'] . ": " . $row['count'] . " 条\n";
}

// 2. 检查最新插入的资源
echo "\n【2】最新插入的10条资源\n";
echo str_repeat("-", 40) . "\n";

$stmt = $pdo->query("SELECT s.title, sc.name as category, s.create_time FROM qf_source s LEFT JOIN qf_source_category sc ON s.source_category_id = sc.source_category_id WHERE s.status = 1 AND s.is_delete = 0 ORDER BY s.source_id DESC LIMIT 10");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $time = date('Y-m-d H:i:s', $row['create_time']);
    echo "[" . $row['category'] . "] " . $row['title'] . "\n";
}

// 3. 检查缓存文件
echo "\n【3】缓存文件检查\n";
echo str_repeat("-", 40) . "\n";

$cacheDir = 'D:/phpstudy_pro/WWW/runtime/api/cache';
if (is_dir($cacheDir)) {
    $files = glob($cacheDir . '/*.cache');
    echo "缓存文件数量: " . count($files) . "\n";
    foreach ($files as $file) {
        $name = basename($file);
        $content = file_get_contents($file);
        $data = json_decode($content, true);
        echo "  - " . $name . ": " . count($data) . " 条数据\n";
    }
} else {
    echo "✗ 缓存目录不存在\n";
}

// 4. 检查配置文件
echo "\n【4】检查配置\n";
echo str_repeat("-", 40) . "\n";

// 读取 .env 文件
$envFile = 'D:/phpstudy_pro/WWW/.env';
if (file_exists($envFile)) {
    $envContent = file_get_contents($envFile);
    if (preg_match('/APP_DEBUG\s*=\s*(\w+)/', $envContent, $matches)) {
        echo "APP_DEBUG: " . $matches[1] . "\n";
    }
    if (preg_match('/DEFAULT_TIMEZONE\s*=\s*(\w+)/', $envContent, $matches)) {
        echo "时区: " . $matches[1] . "\n";
    }
} else {
    echo "✗ .env 文件不存在\n";
}

// 5. 检查是否有其他缓存
echo "\n【5】检查其他可能的缓存\n";
echo str_repeat("-", 40) . "\n";

// 检查是否有 opcache
echo "OPcache 状态: " . (function_exists('opcache_get_status') ? '已启用' : '未启用') . "\n";

// 检查 session 目录
$sessionDir = ini_get('session.save_path');
echo "Session 目录: " . $sessionDir . "\n";

// 6. 建议
echo "\n" . str_repeat("=", 50) . "\n";
echo "【诊断建议】\n";
echo str_repeat("=", 50) . "\n";

// 检查是否有资源
$stmt = $pdo->query("SELECT COUNT(*) as total FROM qf_source WHERE status = 1 AND is_delete = 0");
$total = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

if ($total == 0) {
    echo "✗ 数据库中没有资源数据！\n";
    echo "  请先执行: http://localhost/import_hot_movies.php\n";
} else {
    echo "✓ 数据库中有 " . $total . " 条资源\n";
}

// 检查缓存
if (is_dir($cacheDir) && count(glob($cacheDir . '/*.cache')) > 0) {
    echo "✓ 缓存文件已生成\n";
} else {
    echo "✗ 缓存文件未生成！\n";
    echo "  请执行: http://localhost/refresh_cache.php\n";
}

echo "\n如果前台仍不显示，请尝试：\n";
echo "1. 检查 config/qfshop.php 中的 ranking_type 设置\n";
echo "2. 检查 view/index/news/index.html 模板文件\n";
echo "3. 重启小皮面板(phpStudy)\n";
echo "4. 检查是否有 CDN 缓存\n";
