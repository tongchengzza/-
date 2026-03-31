<?php
// Test external API call with proper headers
header('Content-Type: application/json; charset=utf-8');

$title = '逐玉';
$url = 'https://www.15v5.com/api/frontend/search?q=' . urlencode($title) . '&theme=btlm-V96&limit=200';

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

// Add proper headers like in the fixed httpGet
$headers = [
    'Accept: application/json',
    'Referer: https://www.15v5.com/',
    'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36'
];
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

echo json_encode([
    'http_code' => $httpCode,
    'response_len' => strlen($response),
    'error' => $error,
    'first_500' => substr($response, 0, 500)
], JSON_UNESCAPED_UNICODE);