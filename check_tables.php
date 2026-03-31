<?php
$pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=xinyue_search;charset=utf8mb4', 'root', 'Xinyue@2026!db');

// 查看所有表
echo "=== 数据库表 ===\n";
$stmt = $pdo->query('SHOW TABLES');
foreach ($stmt as $row) {
    echo $row[0] . "\n";
}

echo "\n=== 检查 api 相关表 ===\n";
$stmt = $pdo->query('SHOW TABLES LIKE "%api%"');
foreach ($stmt as $row) {
    echo $row[0] . "\n";
}

echo "\n=== 检查 source 相关表 ===\n";
$stmt = $pdo->query('SHOW TABLES LIKE "%source%"');
foreach ($stmt as $row) {
    echo $row[0] . "\n";
}
