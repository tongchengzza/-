<?php
require __DIR__ . '/vendor/autoload.php';

$cookie = \think\facade\Config::get('qfshop.quark_cookie');
echo "Cookie length: " . strlen($cookie) . "\n";
echo "Cookie prefix: " . substr($cookie, 0, 80) . "...\n";

// Try to get files to check if cookie is valid
$pan = new \netdisk\pan\QuarkPan();
$files = $pan->getFiles();
echo "getFiles result: " . json_encode($files, JSON_UNESCAPED_UNICODE) . "\n";
