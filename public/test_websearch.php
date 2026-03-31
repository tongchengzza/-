<?php
/**
 * 测试 web_search SSE
 */

echo "Testing web_search...\n";
echo str_repeat("=", 50) . "\n\n";

// 使用 curl 调用 SSE 接口
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://127.0.0.1/api/other/web_search?title=后妈');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, false);
curl_setopt($ch, CURLOPT_TIMEOUT, 15);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$response = curl_exec($ch);
$error = curl_error($ch);
curl_close($ch);

echo "Done.\n";
