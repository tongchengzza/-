<?php
/**
 * 检查 API 配置细节
 */

require_once __DIR__ . '/../config/db_config.php';

$pdo = getDbConnection();

// 读取原始配置
$stmt = $pdo->query("SELECT id, name, fixed_params FROM qf_api_list WHERE id = 4");
$row = $stmt->fetch(PDO::FETCH_ASSOC);
echo "原始 fixed_params:\n";
echo $row['fixed_params'] . "\n\n";

// 解析
$params = json_decode($row['fixed_params'], true);
echo "解析后:\n";
var_dump($params);
