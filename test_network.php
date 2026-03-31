<?php
// Test network connectivity from PHP

echo "=== PHP Network Test ===\n\n";

// Test 1: DNS Resolution
echo "1. DNS Resolution:\n";
$host = 'pan.quark.cn';
$ip = gethostbyname($host);
echo "   Host: $host -> IP: $ip\n";
echo "   Result: " . ($ip === $host ? "FAILED" : "OK") . "\n\n";

// Test 2: cURL to IP directly
echo "2. cURL to IP (bypass DNS):\n";
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'https://203.119.175.186/');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Host: pan.quark.cn',
    'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
]);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_MAXREDIRS, 3);

$response = curl_exec($ch);
$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

echo "   HTTP Code: $httpcode\n";
echo "   Error: $error\n";
echo "   Response length: " . strlen($response) . "\n\n";

// Test 3: cURL to domain
echo "3. cURL to Domain:\n";
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'https://pan.quark.cn/');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
]);

$response = curl_exec($ch);
$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

echo "   HTTP Code: $httpcode\n";
echo "   Error: $error\n";

// Test 4: Test Baidu
echo "\n4. Test Baidu (should work):\n";
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'https://www.baidu.com/');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
$response = curl_exec($ch);
$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);
echo "   HTTP Code: $httpcode\n";
echo "   Error: $error\n";
