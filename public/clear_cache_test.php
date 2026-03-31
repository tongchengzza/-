<?php
/**
 * 清除所有相关缓存
 */

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/db_config.php';

$title = '后妈';

// 清除 think 缓存
$cacheDir = dirname(__DIR__) . '/runtime/cache/';
if (is_dir($cacheDir)) {
    $files = glob($cacheDir . '*.php');
    foreach ($files as $file) {
        if (is_file($file)) {
            $content = file_get_contents($file);
            if (strpos($content, $title) !== false) {
                unlink($file);
                echo "Deleted: $file\n";
            }
        }
    }
}

// 清除特定缓存
\think\facade\Cache::delete($title);
\think\facade\Cache::delete($title . '_processing');
\think\facade\Cache::delete('127.0.0.1_' . $title);

echo "Cache cleared\n";

// 测试 API
echo "\nTesting API...\n";
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://127.0.0.1/api/tool/Qsearch');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['title'=>$title]));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);
$r = curl_exec($ch);
curl_close($ch);

$data = json_decode($r, true);
echo "API returned: " . count($data['data'] ?? []) . " items\n";
if (!empty($data['data'])) {
    foreach (array_slice($data['data'], 0, 3) as $item) {
        echo "  - {$item['title']}: {$item['url']}\n";
    }
}
