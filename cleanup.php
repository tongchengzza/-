<?php
$pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=xinyue_search;charset=utf8mb4', 'root', 'Xinyue@2026!db');

// 删除测试数据
$pdo->exec("DELETE FROM qf_source WHERE title LIKE '测试资源-%'");
echo "已清理测试数据" . PHP_EOL;

// 查看当前 is_user=1 的数量
$stmt = $pdo->query("SELECT COUNT(*) as cnt FROM qf_source WHERE is_user=1");
echo "当前 is_user=1 数量: " . $stmt->fetch(PDO::FETCH_ASSOC)['cnt'] . PHP_EOL;
?>