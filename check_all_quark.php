<?php
$pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=xinyue_search;charset=utf8mb4', 'root', 'Xinyue@2026!db');

$stmt = $pdo->query("SELECT conf_key, conf_value FROM qf_conf WHERE conf_key LIKE '%quark%' OR conf_key LIKE '%file%'");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $val = $row['conf_value'];
    if (strlen($val) > 50) {
        echo "{$row['conf_key']}: [len:" . strlen($val) . "] " . substr($val, 0, 50) . "..." . PHP_EOL;
    } else {
        echo "{$row['conf_key']}: {$val}" . PHP_EOL;
    }
}
?>