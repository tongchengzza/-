<?php
$pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=xinyue_search;charset=utf8mb4', 'root', 'Xinyue@2026!db');

echo "=== qf_conf 表结构 ===" . PHP_EOL;
$stmt = $pdo->query("DESC qf_conf");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo $row['Field'] . ' - ' . $row['Type'] . PHP_EOL;
}

echo PHP_EOL . "=== 所有配置项 ===" . PHP_EOL;
$stmt = $pdo->query("SELECT conf_key, conf_value FROM qf_conf");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $val = $row['conf_value'];
    $len = strlen($val);
    if ($len > 80) {
        echo $row['conf_key'] . ": " . substr($val, 0, 60) . "...[len:$len]" . PHP_EOL;
    } else if ($len > 0) {
        echo $row['conf_key'] . ": $val" . PHP_EOL;
    } else {
        echo $row['conf_key'] . ": (空)" . PHP_EOL;
    }
}
?>