<?php
/**
 * 更新 API 线路配置
 */

require_once __DIR__ . '/../config/db_config.php';

$pdo = getDbConnection();

echo "=== 当前 API 配置 ===\n";
$stmt = $pdo->query("SELECT * FROM qf_api_list");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo json_encode($row, JSON_UNESCAPED_UNICODE) . "\n";
}

// 更新 API 线路 4（夸克）为正确配置
echo "\n=== 更新 API 线路 4 ===\n";
$sql = "UPDATE qf_api_list SET 
    url = 'http://127.0.0.1/add.php',
    method = 'GET',
    fixed_params = '{\"search\": \"{keyword}\"}',
    headers = '{}',
    field_map = '{\"list_path\": \"list_path\", \"fields\": {\"title\": \"title\", \"url\": \"url\"}}'
    WHERE id = 4";
$pdo->exec($sql);
echo "更新成功\n";

// 验证更新
echo "\n=== 更新后的配置 ===\n";
$stmt = $pdo->query("SELECT * FROM qf_api_list WHERE id = 4");
$row = $stmt->fetch(PDO::FETCH_ASSOC);
echo json_encode($row, JSON_UNESCAPED_UNICODE) . "\n";
