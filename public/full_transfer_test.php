<?php
/**
 * 完整转存测试
 */

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/db_config.php';
require_once __DIR__ . '/../app/common.php';

$pdo = getDbConnection();
$stmt = $pdo->prepare("SELECT conf_value FROM qf_conf WHERE conf_key = 'baidu_cookie'");
$stmt->execute();
$cookie = $stmt->fetchColumn();

// 模拟转存
$url = 'https://pan.baidu.com/s/1T21CkK7sXvMslxjtwPYN9g';
$code = '1314';

$transfer = new \netdisk\Transfer();
$transfer->url = $url;
$transfer->code = $code;
$transfer->expired_type = 2;
$transfer->ad_fid = '';
$transfer->isType = 0;

echo "开始转存测试...\n";
echo "URL: $url\n";
echo "提取码: $code\n\n";

$result = $transfer->transfer([
    'url' => $url,
    'code' => $code,
    'expired_type' => 2,
    'ad_fid' => '',
    'isType' => 0
]);

echo "转存结果:\n";
print_r($result);
