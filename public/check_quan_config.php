<?php
/**
 * 检查全网搜配置
 */

require_once __DIR__ . '/../config/db_config.php';

$pdo = getDbConnection();

// 检查 qfshop 相关配置
echo "=== qfshop 配置 ===\n";
$stmt = $pdo->query("SELECT conf_key, conf_value FROM qf_conf WHERE conf_key LIKE '%quan%' OR conf_key LIKE '%zc%'");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "{$row['conf_key']}: {$row['conf_value']}\n";
}

// 检查 is_quan_zc 值
echo "\n=== 验证相关配置 ===\n";
$stmt = $pdo->query("SELECT conf_key, conf_value FROM qf_conf WHERE conf_key IN ('is_quan_zc', 'is_quan_type', 'search_type')");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "{$row['conf_key']}: {$row['conf_value']}\n";
}
