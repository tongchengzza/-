<?php
/**
 * 测试直接搜索 API
 */

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://127.0.0.1/api/direct/search');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['title'=>'后妈']));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);
$r = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Code: $http_code\n";
$data = json_decode($r, true);
echo "Count: " . count($data['data'] ?? []) . "\n";
echo "Full response: " . substr($r, 0, 500) . "\n";
