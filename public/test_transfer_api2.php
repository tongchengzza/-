<?php
/**
 * 通过 Web API 测试转存
 */

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://127.0.0.1/api/transfer/save');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
    'title' => '测试资源',
    'url' => 'https://pan.baidu.com/s/1T21CkK7sXvMslxjtwPYN9g',
    'code' => '1314'
]));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 60);
$r = curl_exec($ch);
curl_close($ch);

echo "响应: $r\n";
