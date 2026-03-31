<?php
/**
 * 心悦搜索 - 全面清理所有缓存
 * 项目地址: D:\phpstudy_pro\WWW
 */

header('Content-Type: text/plain; charset=utf-8');

echo "心悦搜索 - 全面清理缓存\n";
echo "项目地址: D:\phpstudy_pro\WWW\n";
echo str_repeat("=", 50) . "\n\n";

// 1. 清理 runtime 缓存
echo "【1】清理 runtime 缓存\n";
$runtimeDir = 'D:/phpstudy_pro/WWW/runtime';
if (is_dir($runtimeDir)) {
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($runtimeDir, RecursiveDirectoryIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST
    );
    $count = 0;
    foreach ($iterator as $file) {
        if ($file->isFile()) {
            unlink($file->getPathname());
            $count++;
        }
    }
    echo "✓ 清理 runtime: {$count} 个文件\n";
}

// 2. 清理 public/cache
echo "\n【2】清理 public/cache\n";
$publicCache = 'D:/phpstudy_pro/WWW/public/cache';
if (is_dir($publicCache)) {
    $files = glob($publicCache . '/*');
    $count = 0;
    foreach ($files as $file) {
        if (is_file($file)) {
            unlink($file);
            $count++;
        }
    }
    echo "✓ 清理 public/cache: {$count} 个文件\n";
} else {
    echo "○ 目录不存在\n";
}

// 3. 清理视图缓存
echo "\n【3】清理视图缓存\n";
$viewCache = 'D:/phpstudy_pro/WWW/runtime/temp';
if (!is_dir($viewCache)) {
    mkdir($viewCache, 0777, true);
    echo "✓ 创建视图缓存目录\n";
}

// 4. 重新生成排行榜缓存
echo "\n【4】重新生成排行榜缓存\n";

$host = '127.0.0.1';
$port = '3306';
$dbname = 'xinyue_search';
$username = 'root';
$password = 'Xinyue@2026!db';

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $stmt = $pdo->query("SELECT source_category_id, name FROM qf_source_category WHERE status = 0 ORDER BY sort DESC");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $cacheDir = 'D:/phpstudy_pro/WWW/runtime/api/cache';
    if (!is_dir($cacheDir)) {
        mkdir($cacheDir, 0777, true);
    }
    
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
        echo "✓ 生成 " . $catName . " 缓存: " . count($items) . " 条\n";
    }
    
} catch (PDOException $e) {
    echo "✗ 数据库错误: " . $e->getMessage() . "\n";
}

echo "\n" . str_repeat("=", 50) . "\n";
echo "✅ 全面清理完成！\n";
echo str_repeat("=", 50) . "\n";
echo "\n现在请执行以下操作：\n";
echo "1. 按 Ctrl+F5 强制刷新浏览器\n";
echo "2. 或者清除浏览器缓存后刷新\n";
echo "3. 如果还不行，重启小皮面板(phpStudy)\n";
echo "\n前台地址: http://localhost/\n";
