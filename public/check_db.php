<?php
/**
 * 数据库检查脚本
 */

require_once __DIR__ . '/../config/db_config.php';

try {
    $pdo = getDbConnection();
    
    // 获取所有表
    echo "=== 数据库表 ===\n";
    $stmt = $pdo->query("SHOW TABLES");
    while ($row = $stmt->fetch()) {
        echo $row[0] . "\n";
    }
    
    // 检查 admin 相关表
    echo "\n=== 检查用户表 ===\n";
    $tables = ['qf_user', 'qf_admin', 'qf_manager', 'user', 'admin'];
    foreach ($tables as $table) {
        try {
            $stmt = $pdo->query("SELECT COUNT(*) FROM $table");
            $count = $stmt->fetchColumn();
            echo "$table: 存在 ($count 条记录)\n";
            
            // 获取前几条记录
            $stmt = $pdo->query("SELECT * FROM $table LIMIT 3");
            $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
            foreach ($users as $u) {
                echo "  - " . json_encode($u, JSON_UNESCAPED_UNICODE) . "\n";
            }
        } catch (Exception $e) {
            echo "$table: 不存在\n";
        }
    }
    
} catch (Exception $e) {
    echo "错误: " . $e->getMessage() . "\n";
}
