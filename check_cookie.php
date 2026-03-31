<?php
$pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=xinyue_search;charset=utf8mb4', 'root', 'Xinyue@2026!db');

echo "=== 检查关键配置 ===" . PHP_EOL;

$keys = ['quark_cookie', 'quark_file', 'quark_file_time', 'quark_banned', 'baidu_cookie'];
foreach ($keys as $key) {
    $stmt = $pdo->prepare("SELECT conf_value FROM qf_conf WHERE conf_key = ?");
    $stmt->execute([$key]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row) {
        $val = $row['conf_value'];
        $len = strlen($val);
        if ($len > 150) {
            echo "$key: [长度:$len] " . substr($val, 0, 100) . "..." . PHP_EOL;
        } else if ($len > 0) {
            echo "$key: $val" . PHP_EOL;
        } else {
            echo "$key: (空)" . PHP_EOL;
        }
    } else {
        echo "$key: (不存在)" . PHP_EOL;
    }
}
?>