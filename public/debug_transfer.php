<?php
/**
 * 调试转存问题
 */

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/db_config.php';

// 获取数据库配置的 cookie
$pdo = getDbConnection();
$stmt = $pdo->prepare("SELECT conf_value FROM qf_conf WHERE conf_key = 'baidu_cookie'");
$stmt->execute();
$cookie = $stmt->fetchColumn();

echo "Cookie 长度: " . strlen($cookie) . "\n";
echo "Cookie 前100字符: " . substr($cookie, 0, 100) . "\n\n";

// 测试 BaiduWork
$network = new \netdisk\pan\BaiduWork($cookie);

echo "获取 bdstoken...\n";
$bdstoken = $network->getBdstoken();
echo "bdstoken 结果: ";
var_dump($bdstoken);

if (is_numeric($bdstoken)) {
    echo "错误码: $bdstoken\n";
    echo "错误信息: " . $network->getErrorMessage($bdstoken) . "\n";
}
