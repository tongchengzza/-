<?php
require __DIR__ . '/../vendor/autoload.php';

$transfer = new netdisk\Transfer();
$urlData = [
    'url' => 'https://pan.quark.cn/s/8c4a414cc8de',
    'code' => '',
    'expired_type' => 2,
    'isType' => 0,
    'ad_fid' => '',
];

echo "Testing Quark transfer...\n";
$res = $transfer->transfer($urlData);
echo json_encode($res, JSON_UNESCAPED_UNICODE);