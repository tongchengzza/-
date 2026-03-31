<?php
/**
 * 测试全新的搜索词
 */

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://127.0.0.1/api/tool/Qsearch');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['title'=>'全新测试词xyz123']));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);
$r = curl_exec($ch);
curl_close($ch);

$data = json_decode($r, true);
echo "Count: " . count($data['data'] ?? []) . "\n";
echo "Full response: " . substr($r, 0, 500) . "\n";
