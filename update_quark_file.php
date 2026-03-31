<?php
$pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=xinyue_search;charset=utf8mb4', 'root', 'Xinyue@2026!db');

$stmt = $pdo->prepare("UPDATE qf_conf SET conf_value = ? WHERE conf_key = 'quark_file'");
$stmt->execute(['夸克转存']);
echo "更新 quark_file: " . ($stmt->rowCount() > 0 ? "成功" : "无变化") . PHP_EOL;

$stmt = $pdo->prepare("UPDATE qf_conf SET conf_value = ? WHERE conf_key = 'quark_file_time'");
$stmt->execute(['夸克转存']);
echo "更新 quark_file_time: " . ($stmt->rowCount() > 0 ? "成功" : "无变化") . PHP_EOL;

// 验证
$stmt = $pdo->query("SELECT conf_key, conf_value FROM qf_conf WHERE conf_key LIKE 'quark_file%'");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "{$row['conf_key']} = {$row['conf_value']}" . PHP_EOL;
}
?>