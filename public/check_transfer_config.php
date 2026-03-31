<?php
/**
 * 检查转存配置
 */

require_once __DIR__ . '/../config/db_config.php';

$pdo = getDbConnection();

// 检查转存相关配置
$stmt = $pdo->query("SELECT conf_key, conf_value FROM qf_conf WHERE conf_key IN ('baidu_file', 'baidu_file_time', 'baidu_cookie')");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    if ($row['conf_key'] === 'baidu_cookie') {
        echo "{$row['conf_key']}: " . strlen($row['conf_value']) . " 字符\n";
    } else {
        echo "{$row['conf_key']}: {$row['conf_value']}\n";
    }
}
