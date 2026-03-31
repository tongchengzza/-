<?php
/**
 * 心悦搜索 - 清除所有缓存并重新生成
 * 项目地址: D:\phpstudy_pro\WWW
 */

header('Content-Type: text/plain; charset=utf-8');

echo "心悦搜索 - 缓存刷新工具\n";
echo "项目地址: D:\phpstudy_pro\WWW\n";
echo str_repeat("=", 50) . "\n\n";

echo "开始清理缓存...\n\n";

// 1. 清理 runtime 缓存
echo "【1】清理 runtime 缓存\n";

$dir1 = 'D:/phpstudy_pro/WWW/runtime/cache';
$dir2 = 'D:/phpstudy_pro/WWW/runtime/temp';
$dir3 = 'D:/phpstudy_pro/WWW/runtime/api/cache';

$runtimeDirs = array($dir1, $dir2, $dir3);

foreach ($runtimeDirs as $dir) {
    if (is_dir($dir)) {
        $files = glob($dir . '/*');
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

// 2. 重新生成排行榜缓存
echo "\n【2】重新生成排行榜缓存\n";

// 数据库配置
$host = '127.0.0.1';
$port = '3306';
$dbname = 'xinyue_search';
$username = 'root';
$password = 'Xinyue@2026!db';

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // 获取分类
    $stmt = $pdo->query("SELECT source_category_id, name FROM qf_source_category WHERE status = 0 ORDER BY sort DESC");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $cacheDir = 'D:/phpstudy_pro/WWW/runtime/api/cache';
    if (!is_dir($cacheDir)) {
        mkdir($cacheDir, 0777, true);
    }
    
    foreach ($categories as $cat) {
        $catId = $cat['source_category_id'];
        $catName = $cat['name'];
        
        // 查询该分类的最新资源
        $sql = "SELECT source_id as id, title, create_time as time FROM qf_source WHERE source_category_id = " . intval($catId) . " AND status = 1 AND is_delete = 0 AND is_time = 0 ORDER BY create_time DESC LIMIT 10";
        $stmt = $pdo->query($sql);
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // 处理时间格式
        foreach ($items as $key => $item) {
            $items[$key]['times'] = substr($item['time'], 5, 5);
            unset($items[$key]['time']);
        }
        
        // 写入缓存文件
        $cacheFile = $cacheDir . '/ranking_data_' . $catName . '.cache';
        file_put_contents($cacheFile, json_encode($items, JSON_UNESCAPED_UNICODE));
        echo "✓ 生成 " . $catName . " 缓存: " . count($items) . " 条数据\n";
    }
    
} catch (PDOException $e) {
    echo "✗ 数据库错误: " . $e->getMessage() . "\n";
}

echo "\n" . str_repeat("=", 50) . "\n";
echo "✅ 缓存清理和重建完成！\n";
echo str_repeat("=", 50) . "\n";
echo "\n项目地址: D:\phpstudy_pro\WWW\n";
echo "前台地址: http://localhost/\n";
echo "后台地址: http://127.0.0.1/qfadmin/admin/login/\n";
echo "\n提示：按 Ctrl+F5 强制刷新浏览器缓存\n";
