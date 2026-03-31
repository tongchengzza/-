<?php
$pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=xinyue_search;charset=utf8mb4', 'root', 'Xinyue@2026!db');

$stmt = $pdo->query("SELECT source_id,title,my_url,my_code FROM qf_source WHERE is_user=1 AND title LIKE '%美剧%'");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "ID: {$row['source_id']}, {$row['title']}" . PHP_EOL;
    echo "链接: {$row['my_url']}, 提取码: {$row['my_code']}" . PHP_EOL;
}
echo "查询完成" . PHP_EOL;
?>