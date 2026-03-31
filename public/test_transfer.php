<?php
/**
 * 测试转存 API
 */

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://127.0.0.1/api/other/save_url');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
    'title' => '测试标题',
    'url' => 'https://pan.baidu.com/s/1T21CkK7sXvMslxjtwPYN9g?pwd=1314'
]));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);
$r = curl_exec($ch);
curl_close($ch);

echo "Response: $r\n";
