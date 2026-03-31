<?php
/**
 * 检查缓存数据和模板输出
 */

header('Content-Type: text/html; charset=utf-8');

$cacheDir = 'D:/phpstudy_pro/WWW/runtime/api/cache';

echo "<h1>缓存数据检查</h1>";
echo "<pre>";

$files = glob($cacheDir . '/*.cache');
foreach ($files as $file) {
    $name = basename($file);
    $content = file_get_contents($file);
    $data = json_decode($content, true);
    
    echo "=== $name ===\n";
    echo "记录数: " . count($data) . "\n";
    foreach ($data as $item) {
        echo "  - {$item['title']}\n";
        echo "    src: {$item['src']}\n";
        $filepath = 'D:/phpstudy_pro/WWW/public' . $item['src'];
        echo "    文件存在: " . (file_exists($filepath) ? '是' : '否') . "\n";
    }
    echo "\n";
}

echo "</pre>";

// 测试缓存读取
echo "<h1>模拟前台读取</h1>";
echo "<div style='display:flex;flex-wrap:wrap;gap:10px;'>";

foreach ($files as $file) {
    $content = file_get_contents($file);
    $data = json_decode($content, true);
    
    foreach ($data as $item) {
        $filepath = 'D:/phpstudy_pro/WWW/public' . $item['src'];
        if (file_exists($filepath)) {
            echo "<div style='text-align:center;width:120px;'>";
            echo "<img src='{$item['src']}' style='width:100px;height:140px;border:1px solid #ccc;'>";
            echo "<p style='font-size:12px;margin:5px 0;'>{$item['title']}</p>";
            echo "</div>";
        } else {
            echo "<div style='text-align:center;width:120px;background:#fee;'>";
            echo "<p style='color:red;'>文件不存在</p>";
            echo "<p>{$item['src']}</p>";
            echo "</div>";
        }
    }
}

echo "</div>";
