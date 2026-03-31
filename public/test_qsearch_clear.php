<?php
/**
 * 测试全网搜（清除缓存版本）
 */

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/db_config.php';

// 清除缓存
$cacheFile = dirname(__DIR__) . '/runtime/cache/qf_' . md5('后妈') . '.php';
if (file_exists($cacheFile)) {
    unlink($cacheFile);
    echo "已清除缓存文件\n";
}

// 调用 API
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://127.0.0.1/api/tool/Qsearch');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['title'=>'后妈']));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);
$r = curl_exec($ch);
curl_close($ch);

$data = json_decode($r, true);
echo "返回数据: " . count($data['data'] ?? []) . " 条\n";
if (!empty($data['data'])) {
    foreach (array_slice($data['data'], 0, 3) as $item) {
        echo "  - {$item['title']}: {$item['url']}\n";
    }
} else {
    echo "无数据\n";
    echo "原始响应: " . substr($r, 0, 500) . "\n";
}
