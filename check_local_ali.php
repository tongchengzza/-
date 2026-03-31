<?php
$pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=xinyue_search;charset=utf8mb4', 'root', 'Xinyue@2026!db');
$stmt = $pdo->prepare('SELECT conf_key, conf_value FROM qf_conf WHERE conf_key IN (?, ?, ?, ?)');
$stmt->execute(['quark_cookie', 'ali_file', 'ali_file_time', 'baidu_file']);
while ($r = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo $r['conf_key'] . ': ' . substr($r['conf_value'], 0, 100) . PHP_EOL;
}
