<?php
$pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=xinyue_search;charset=utf8mb4', 'root', 'Xinyue@2026!db');

$stmt = $pdo->query("SELECT COUNT(*) as total FROM qf_source WHERE is_delete=0");
$row = $stmt->fetch(PDO::FETCH_ASSOC);
echo "总资源数: " . $row['total'] . PHP_EOL;

$stmt = $pdo->query("SELECT COUNT(*) as user_count FROM qf_source WHERE is_user=1 AND is_delete=0");
$row = $stmt->fetch(PDO::FETCH_ASSOC);
echo "已转存到自己网盘的资源数 (is_user=1): " . $row['user_count'] . PHP_EOL;

$stmt = $pdo->query("SELECT COUNT(*) as not_user_count FROM qf_source WHERE is_user=0 AND is_delete=0");
$row = $stmt->fetch(PDO::FETCH_ASSOC);
echo "未转存的资源数 (is_user=0): " . $row['not_user_count'] . PHP_EOL;

echo PHP_EOL . "=== is_user=1 的资源示例 ===" . PHP_EOL;
$stmt = $pdo->query("SELECT source_id, title, url, is_user FROM qf_source WHERE is_user=1 AND is_delete=0 LIMIT 5");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "ID: {$row['source_id']}, Title: {$row['title']}, is_user: {$row['is_user']}" . PHP_EOL;
    echo "URL: {$row['url']}" . PHP_EOL;
    echo "---" . PHP_EOL;
}
?>