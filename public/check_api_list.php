<?php
/**
 * 检查 API 列表配置
 */

require_once __DIR__ . '/../config/db_config.php';

$pdo = getDbConnection();

// 检查 API 列表
echo "=== qf_api_list 表数据 ===\n";
$stmt = $pdo->query("SELECT id, name, type, pantype, url, method, count, weight, status FROM qf_api_list WHERE status = 1");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($rows as $row) {
    echo json_encode($row, JSON_UNESCAPED_UNICODE) . "\n";
}

echo "\n=== 按 pantype 统计 ===\n";
$stmt = $pdo->query("SELECT pantype, COUNT(*) as cnt FROM qf_api_list WHERE status = 1 GROUP BY pantype");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $types = [0 => '夸克', 2 => '百度', 3 => 'UC', 4 => '迅雷'];
    $typeName = $types[$row['pantype']] ?? '未知';
    echo "{$typeName}({$row['pantype']}): {$row['cnt']} 条\n";
}
