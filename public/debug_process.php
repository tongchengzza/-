<?php
/**
 * 测试 processUrl
 */

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/db_config.php';

$testUrls = [
    'https://pan.baidu.com/s/1T21CkK7sXvMslxjtwPYN9g?pwd=1314',
    'https://pan.quark.cn/s/abc123',
];

foreach ($testUrls as $url) {
    $substring = strstr($url, 's/');
    echo "URL: $url\n";
    echo "After strstr: " . ($substring ?: 'false') . "\n\n";
}

// 测试实际的 processUrl 流程
echo "=== 模拟 processUrl ===\n";
$item = [
    'title' => '测试标题',
    'url' => 'https://pan.baidu.com/s/1T21CkK7sXvMslxjtwPYN9g?pwd=1314',
    'stoken' => '',
];

$num_success = 0;
$datas = [];

$substring = strstr($item['url'], 's/');
if ($substring === false) {
    echo "URL 格式错误，跳过\n";
} else {
    echo "URL 格式正确，substring: $substring\n";
    
    // 提取 code
    $code = '';
    if (preg_match('/\?pwd=([^,\s&]+)/', $item['url'], $pwdMatch)) {
        $code = trim($pwdMatch[1]);
    }
    echo "提取码: $code\n";
}
