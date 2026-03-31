<?php
$pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=xinyue_search;charset=utf8mb4', 'root', 'Xinyue@2026!db');

$stmt = $pdo->query('SELECT * FROM qf_api_list');
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "=== 搜索线路列表 ===\n";
foreach ($rows as $row) {
    echo "ID: {$row['id']}\n";
    echo "名称: {$row['name']}\n";
    echo "类型: {$row['type']}\n";
    echo "网盘: {$row['pantype']}\n";
    echo "状态: {$row['status']}\n";
    echo "权重: {$row['weight']}\n";
    echo "URL: {$row['url']}\n";
    echo "---\n";
}
