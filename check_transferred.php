<?php
$pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=xinyue_search;charset=utf8mb4', 'root', 'Xinyue@2026!db');

echo "=== 已转存到自己网盘的资源 (is_user=1) ===" . PHP_EOL;
$stmt = $pdo->query("SELECT source_id, title, url, my_url, my_code FROM qf_source WHERE is_user=1 AND is_delete=0");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "ID: {$row['source_id']}" . PHP_EOL;
    echo "标题: {$row['title']}" . PHP_EOL;
    echo "原始链接: {$row['url']}" . PHP_EOL;
    echo "我的分享: {$row['my_url']}" . PHP_EOL;
    echo "提取码: {$row['my_code']}" . PHP_EOL;
    echo "---" . PHP_EOL;
}
?>