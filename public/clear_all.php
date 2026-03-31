<?php
/**
 * 强制清除所有缓存
 */

header('Content-Type: text/plain; charset=utf-8');

echo "清除所有缓存...\n\n";

// 删除 runtime 目录
$runtimeDir = 'D:/phpstudy_pro/WWW/runtime';
if (is_dir($runtimeDir)) {
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($runtimeDir, RecursiveDirectoryIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST
    );
    foreach ($iterator as $file) {
        if ($file->isFile()) {
            unlink($file->getPathname());
        } elseif ($file->isDir()) {
            rmdir($file->getPathname());
        }
    }
    echo "✓ runtime 已清空\n";
}

// 重建目录
@mkdir($runtimeDir . '/cache', 0777, true);
@mkdir($runtimeDir . '/temp', 0777, true);
@mkdir($runtimeDir . '/api/cache', 0777, true);
echo "✓ 目录已重建\n";

// 重新生成数据缓存
echo "\n重新生成数据缓存...\n";

$host = '127.0.0.1';
$port = '3306';
$dbname = 'xinyue_search';
$username = 'root';
$password = 'Xinyue@2026!db';

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("数据库连接失败\n");
}

$cacheDir = 'D:/phpstudy_pro/WWW/runtime/api/cache';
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
    echo "✓ $catName: " . count($items) . " 条\n";
}

echo "\n✅ 完成！请刷新 http://localhost/\n";
echo "按 Ctrl+F5 强制刷新浏览器\n";
