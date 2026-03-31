<?php
$pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=xinyue_search;charset=utf8mb4', 'root', 'Xinyue@2026!db');

// 更新百度转存目录
$stmt = $pdo->prepare("UPDATE qf_conf SET conf_value = ? WHERE conf_key = 'baidu_file'");
$stmt->execute(['百度转存目录']);
echo "更新 baidu_file: " . ($stmt->rowCount() > 0 ? "成功" : "无变化") . PHP_EOL;

// 更新百度临时资源目录
$stmt = $pdo->prepare("UPDATE qf_conf SET conf_value = ? WHERE conf_key = 'baidu_file_time'");
$stmt->execute(['百度临时资源目录']);
echo "更新 baidu_file_time: " . ($stmt->rowCount() > 0 ? "成功" : "无变化") . PHP_EOL;

// 验证
$stmt = $pdo->query("SELECT conf_key, conf_value FROM qf_conf WHERE conf_key IN ('baidu_file', 'baidu_file_time')");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "{$row['conf_key']} = {$row['conf_value']}" . PHP_EOL;
}
?>