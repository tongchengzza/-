<?php
/**
 * 检查配置
 */

require_once __DIR__ . '/../config/db_config.php';

try {
    $pdo = getDbConnection();
    
    // 检查 search_type 配置
    echo "=== qf_conf 配置 ===\n";
    $stmt = $pdo->query("SELECT conf_key, conf_value FROM qf_conf");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        if (strpos($row['conf_key'], 'search') !== false || 
            strpos($row['conf_key'], 'home') !== false ||
            strpos($row['conf_key'], 'app') !== false) {
            echo "{$row['conf_key']}: {$row['conf_value']}\n";
        }
    }
    
    // 统计 is_time 分布
    echo "\n=== is_time 分布 ===\n";
    $stmt = $pdo->query("SELECT is_time, COUNT(*) as cnt FROM qf_source WHERE status = 1 AND is_delete = 0 GROUP BY is_time");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "is_time = {$row['is_time']}: {$row['cnt']} 条\n";
    }
    
    // 检查 is_time = 0 的数据
    echo "\n=== is_time = 0 的数据 ===\n";
    $stmt = $pdo->query("SELECT source_id, title FROM qf_source WHERE status = 1 AND is_delete = 0 AND is_time = 0 LIMIT 5");
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "找到 " . count($rows) . " 条\n";
    foreach ($rows as $row) {
        echo "ID: {$row['source_id']}, 标题: {$row['title']}\n";
    }
    
} catch (Exception $e) {
    echo "错误: " . $e->getMessage() . "\n";
}
