<?php
/**
 * 测试搜索API
 */

require_once __DIR__ . '/../config/db_config.php';

try {
    $pdo = getDbConnection();
    
    // 测试搜索 "电影"
    echo "=== 测试搜索 '电影' ===\n";
    
    $stmt = $pdo->prepare("SELECT * FROM qf_source WHERE status = 1 AND is_delete = 0 AND title LIKE ? LIMIT 10");
    $stmt->execute(['%电影%']);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "找到 " . count($results) . " 条结果\n";
    foreach ($results as $row) {
        echo "ID: {$row['source_id']}, 标题: {$row['title']}\n";
    }
    
    // 测试分类
    echo "\n=== 测试搜索 '短剧' ===\n";
    $stmt = $pdo->prepare("SELECT s.*, c.name as category_name FROM qf_source s LEFT JOIN qf_source_category c ON s.source_category_id = c.source_category_id WHERE s.status = 1 AND s.is_delete = 0 AND s.title LIKE ? LIMIT 10");
    $stmt->execute(['%短剧%']);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "找到 " . count($results) . " 条结果\n";
    foreach ($results as $row) {
        echo "ID: {$row['source_id']}, 标题: {$row['title']}, 分类: {$row['category_name']}\n";
    }
    
} catch (Exception $e) {
    echo "错误: " . $e->getMessage() . "\n";
}
