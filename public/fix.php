<?php
/**
 * 快速修复 - 直接操作数据库显示资源
 */

header('Content-Type: text/plain; charset=utf-8');

echo "心悦搜索 - 快速修复工具\n";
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

// 检查当前资源数量
echo "当前资源数量:\n";
$stmt = $pdo->query("SELECT sc.name, COUNT(s.source_id) as count FROM qf_source_category sc LEFT JOIN qf_source s ON sc.source_category_id = s.source_category_id AND s.status = 1 AND s.is_delete = 0 GROUP BY sc.source_category_id, sc.name");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "  " . $row['name'] . ": " . $row['count'] . " 条\n";
}

// 检查是否有 is_sys=1 的分类
echo "\n检查分类配置:\n";
$stmt = $pdo->query("SELECT name, is_sys, is_type FROM qf_source_category WHERE status = 0");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "  " . $row['name'] . " - is_sys: " . $row['is_sys'] . ", is_type: " . $row['is_type'] . "\n";
}

// 检查 conf 表中是否有 ranking_type 设置
echo "\n检查配置项:\n";
$stmt = $pdo->query("SELECT conf_key, conf_value FROM qf_conf WHERE conf_key IN ('ranking_type', 'ranking_num', 'home_new')");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "  " . $row['conf_key'] . " = " . $row['conf_value'] . "\n";
}

echo "\n" . str_repeat("=", 50) . "\n";
echo "修复建议:\n";
echo str_repeat("=", 50) . "\n";

// 检查 is_sys 字段
$stmt = $pdo->query("SELECT COUNT(*) as count FROM qf_source_category WHERE is_sys = 1 AND status = 0");
$sysCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

if ($sysCount == 0) {
    echo "✗ 问题发现: 没有 is_sys=1 的分类！\n";
    echo "  前台只会显示 is_sys=1 的分类数据\n";
    echo "  正在修复...\n";
    
    // 将所有分类设置为 is_sys=1
    $pdo->query("UPDATE qf_source_category SET is_sys = 1 WHERE status = 0");
    echo "✓ 已修复: 所有分类已设置为 is_sys=1\n";
} else {
    echo "✓ is_sys 配置正常\n";
}

// 检查 is_type 字段
$stmt = $pdo->query("SELECT COUNT(*) as count FROM qf_source_category WHERE is_type = 0 AND is_sys = 1 AND status = 0");
$typeCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

if ($typeCount == 0) {
    echo "✗ 问题发现: 没有 is_type=0 的分类！\n";
    echo "  正在修复...\n";
    $pdo->query("UPDATE qf_source_category SET is_type = 0 WHERE status = 0");
    echo "✓ 已修复: 所有分类已设置为 is_type=0\n";
} else {
    echo "✓ is_type 配置正常\n";
}

// 重新生成缓存
echo "\n重新生成缓存...\n";
$cacheDir = 'D:/phpstudy_pro/WWW/runtime/api/cache';
if (!is_dir($cacheDir)) {
    mkdir($cacheDir, 0777, true);
}

$stmt = $pdo->query("SELECT source_category_id, name FROM qf_source_category WHERE status = 0 ORDER BY sort DESC");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($categories as $cat) {
    $catId = intval($cat['source_category_id']);
    $catName = $cat['name'];
    
    $sql = "SELECT source_id as id, title, create_time as time FROM qf_source WHERE source_category_id = $catId AND status = 1 AND is_delete = 0 AND is_time = 0 ORDER BY create_time DESC LIMIT 10";
    $stmt = $pdo->query($sql);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($items as $key => $item) {
        $items[$key]['times'] = substr($item['time'], 5, 5);
        unset($items[$key]['time']);
    }
    
    $cacheFile = $cacheDir . '/ranking_data_' . $catName . '.cache';
    file_put_contents($cacheFile, json_encode($items, JSON_UNESCAPED_UNICODE));
    echo "  ✓ $catName: " . count($items) . " 条\n";
}

echo "\n" . str_repeat("=", 50) . "\n";
echo "✅ 修复完成！\n";
echo str_repeat("=", 50) . "\n";
echo "\n请刷新前台页面: http://localhost/\n";
echo "按 Ctrl+F5 强制刷新\n";
