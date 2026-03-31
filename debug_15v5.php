<?php
/**
 * 调试 15v5 save_url 调用 - 服务器版本
 */
header('Content-Type: text/plain; charset=utf-8');

$shareLink = 'https://pan.baidu.com/s/1gy6V5-Wum1FYlwD-rGW1DA';
$title = '测试视频';

$saveData = http_build_query([
    'title' => $title,
    'url' => $shareLink,
    'stoken' => ''
]);

echo "Calling save_url...\n";

$ch = curl_init('http://127.0.0.1/api/other/save_url');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $saveData);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/x-www-form-urlencoded']);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$saveResponse = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);
curl_close($ch);

echo "HTTP Code: $httpCode\n";
echo "Curl Error: $curlError\n";
echo "Response: $saveResponse\n";

$result = json_decode($saveResponse, true);
if (!empty($result['data']['url'])) {
    echo "SUCCESS: transferred URL = " . $result['data']['url'] . "\n";
} else {
    echo "FAILED: " . ($result['message'] ?? 'unknown error') . "\n";
}
