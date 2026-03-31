<?php
/**
 * 关闭 URL 验证测试
 */

require_once __DIR__ . '/../config/db_config.php';

$pdo = getDbConnection();

// 关闭验证
$pdo->exec("UPDATE qf_conf SET conf_value = '0' WHERE conf_key = 'is_quan_zc'");

echo "已设置 is_quan_zc = 0 (关闭验证)\n";

// 验证
$stmt = $pdo->query("SELECT conf_value FROM qf_conf WHERE conf_key = 'is_quan_zc'");
echo "当前 is_quan_zc = " . $stmt->fetchColumn() . "\n";
