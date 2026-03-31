<?php
/**
 * 测试转存功能
 */

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/db_config.php';
require_once __DIR__ . '/../app/common.php';

// 测试百度网盘转存
$urlData = [
    'url' => 'https://pan.baidu.com/s/1T21CkK7sXvMslxjtwPYN9g',
    'code' => '1314',
    'expired_type' => 2,
    'ad_fid' => '',
    'isType' => 0,
];

$transfer = new \netdisk\Transfer();
$result = $transfer->transfer($urlData);

echo "转存结果:\n";
echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
