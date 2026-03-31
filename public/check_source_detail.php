<?php
/**
 * 检查网盘链接数据
 */

require_once __DIR__ . '/../config/db_config.php';

$pdo = getDbConnection();

// 检查所有有网盘链接的资源
echo "=== 检查 qf_source 表的 url 和 content 字段 ===\n";

$stmt = $pdo->query("SELECT source_id, title, url, content, source_category_id FROM qf_source WHERE status = 1 AND is_delete = 0 LIMIT 20");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($rows as $row) {
    echo "ID: {$row['source_id']}\n";
    echo "标题: {$row['title']}\n";
    echo "url: {$row['url']}\n";
    echo "content: {$row['content']}\n";
    echo "---\n";
}

echo "\n=== 按 source_category_id 统计 ===\n";
$stmt = $pdo->query("SELECT source_category_id, COUNT(*) as cnt FROM qf_source WHERE status = 1 AND is_delete = 0 GROUP BY source_category_id");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "分类ID {$row['source_category_id']}: {$row['cnt']} 条\n";
}
