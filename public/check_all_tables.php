<?php
/**
 * 检查所有表
 */

require_once __DIR__ . '/../config/db_config.php';

$pdo = getDbConnection();

// 获取所有表
echo "=== 数据库所有表 ===\n";
$stmt = $pdo->query("SHOW TABLES");
while ($row = $stmt->fetch()) {
    echo $row[0] . "\n";
}

// 检查 api_list 表（可能是网盘转发相关）
echo "\n=== qf_api_list 表结构 ===\n";
try {
    $stmt = $pdo->query("DESCRIBE qf_api_list");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "{$row['Field']}: {$row['Type']}\n";
    }
    
    echo "\n=== qf_api_list 前10条 ===\n";
    $stmt = $pdo->query("SELECT * FROM qf_api_list LIMIT 10");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo json_encode($row, JSON_UNESCAPED_UNICODE) . "\n";
    }
} catch (Exception $e) {
    echo "表不存在: " . $e->getMessage() . "\n";
}
