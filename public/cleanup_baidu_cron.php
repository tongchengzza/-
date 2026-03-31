<?php
/**
 * 百度网盘自动清理脚本
 * 用于Windows定时任务调用
 * 
 * 功能：当百度容量达到5000GB时，自动删除最旧的文件释放4000GB空间，保留1000GB
 */

// 调用本地API
$apiUrl = 'http://127.0.0.1/api/other/cleanup_baidu';

$ch = curl_init($apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 300); // 最多5分钟超时
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
    'threshold' => 5000,    // 5000GB时触发
    'target_free' => 4000   // 释放4000GB
]));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/x-www-form-urlencoded']);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

// 记录执行日志
$logFile = __DIR__ . '/cleanup_baidu_cron.log';
$timestamp = date('Y-m-d H:i:s');
$logMessage = "[$timestamp] HTTP Code: $httpCode | Response: " . substr($response, 0, 200) . "\n";
file_put_contents($logFile, $logMessage, FILE_APPEND);

// 退出代码
exit($httpCode === 200 ? 0 : 1);
