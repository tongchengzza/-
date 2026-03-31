<?php
$pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=xinyue_search;charset=utf8mb4', 'root', 'Xinyue@2026!db');

$stmt = $pdo->query("SELECT source_id,title,url,my_url,my_code FROM qf_source WHERE is_user=1 ORDER BY source_id DESC LIMIT 10");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "ID: {$row['source_id']}, title: {$row['title']}" . PHP_EOL;
    echo "原始: {$row['url']}" . PHP_EOL;
    echo "我的: {$row['my_url']}, code: {$row['my_code']}" . PHP_EOL;
    echo "---" . PHP_EOL;
}
?>