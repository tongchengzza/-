<?php
/**
 * 检查资源表结构
 */

require_once __DIR__ . '/../config/db_config.php';

try {
    $pdo = getDbConnection();
    
    // 查看表结构
    echo "=== qf_source 表结构 ===\n";
    $stmt = $pdo->query("DESCRIBE qf_source");
    $fields = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($fields as $field) {
        echo "{$field['Field']}: {$field['Type']} {$field['Null']}\n";
    }
    
    // 检查数据
    echo "\n=== 前5条资源 ===\n";
    $stmt = $pdo->query("SELECT * FROM qf_source LIMIT 5");
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $row) {
        echo json_encode($row, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . "\n\n";
    }
    
    // 测试 LIKE 查询
    echo "=== 测试 title LIKE '%五十%' ===\n";
    $sql = "SELECT * FROM qf_source WHERE title LIKE '%五十%' LIMIT 5";
    $stmt = $pdo->query($sql);
    echo "找到: " . $stmt->rowCount() . " 条\n";
    
} catch (Exception $e) {
    echo "错误: " . $e->getMessage() . "\n";
}
