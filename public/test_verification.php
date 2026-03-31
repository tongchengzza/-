<?php
/**
 * 测试 URL 验证
 */

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/db_config.php';

$testUrl = 'https://pan.baidu.com/s/1T21CkK7sXvMslxjtwPYN9g?pwd=1314';

echo "Testing verification for: $testUrl\n\n";

$transfer = new \netdisk\Transfer();

$code = '';
if (preg_match('/\?pwd=([^,\s&]+)/', $testUrl, $pwdMatch)) {
    $code = trim($pwdMatch[1]);
}

$urlData = [
    'url' => $testUrl,
    'code' => $code,
    'isType' => 1
];

echo "Request data:\n";
echo "URL: {$urlData['url']}\n";
echo "Code: {$urlData['code']}\n";
echo "isType: {$urlData['isType']}\n\n";

echo "Calling transfer...\n";
$res = $transfer->transfer($urlData);

echo "Response:\n";
var_dump($res);
