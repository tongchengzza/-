<?php
$pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=xinyue_search;charset=utf8mb4', 'root', 'Xinyue@2026!db');
$stmt = $pdo->query("SELECT source_id,title,is_type,my_url FROM qf_source WHERE is_user=1 ORDER BY source_id DESC LIMIT 20");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "ID: {$row['source_id']}, is_type: {$row['is_type']}, title: {$row['title']}" . PHP_EOL;
}
?>