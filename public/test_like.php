<?php
/**
 * 测试 LIKE 查询
 */

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/db_config.php';

$pdo = getDbConnection();

// 测试几个不同的词
$testWords = ['电影', '后妈', '闪婚', '速度'];

foreach ($testWords as $word) {
    $stmt = $pdo->prepare("SELECT title FROM qf_source WHERE status = 1 AND is_delete = 0 AND is_time = 0 AND title LIKE ? LIMIT 5");
    $stmt->execute(["%$word%"]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "搜索 '$word': 找到 " . count($rows) . " 条\n";
    foreach ($rows as $row) {
        echo "  - {$row['title']}\n";
    }
    echo "\n";
}
