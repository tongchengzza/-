<?php
/**
 * 调试 15v5 的 save_url 调用
 */
header('Content-Type: text/plain; charset=utf-8');

$shareLink = 'https://pan.quark.cn/s/5b73bfbe58e9';
$title = '逐玉';

$saveData = http_build_query([
    'title' => $title,
    'url' => $shareLink,
    'stoken' => ''
]);

echo "Calling save_url with:\n";
echo "URL: $shareLink\n";
echo "Data: $saveData\n\n";

$ch = curl_init('http://127.0.0.1/api/other/save_url');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $saveData);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/x-www-form-urlencoded']);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

$saveResponse = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);
curl_close($ch);

echo "HTTP Code: $httpCode\n";
echo "Curl Error: $curlError\n";
echo "Raw Response: $saveResponse\n\n";

$saveResult = json_decode($saveResponse, true);
echo "Parsed result:\n";
var_dump($saveResult);

if (!empty($saveResult['data']['url'])) {
    echo "\nfinalUrl = " . $saveResult['data']['url'] . "\n";
} else {
    echo "\nUsing original link: $shareLink\n";
}
