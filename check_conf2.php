<?php
$pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=xinyue_search;charset=utf8mb4', 'root', 'Xinyue@2026!db');

// 检查所有配置
$stmt = $pdo->query('SELECT conf_key, conf_value FROM qf_conf LIMIT 200');
echo "=== 所有配置 ===\n";
foreach ($stmt as $row) {
    // 隐藏敏感信息
    if (strpos($row['conf_key'], 'cookie') !== false || strpos($row['conf_key'], 'token') !== false || strpos($row['conf_key'], 'secret') !== false) {
        $row['conf_value'] = substr($row['conf_value'], 0, 30) . '...[已隐藏]';
    }
    echo $row['conf_key'] . ' = ' . $row['conf_value'] . "\n";
}

// 检查是否有 baidu_cookie 等配置
echo "\n=== 检查网盘配置 ===\n";
$keys = ['baidu_cookie', 'quark_cookie', 'baidu_file', 'quark_file', 'is_quan_zc', 'is_quan_type'];
foreach ($keys as $key) {
    $stmt = $pdo->prepare('SELECT conf_value FROM qf_conf WHERE conf_key = ?');
    $stmt->execute([$key]);
    $result = $stmt->fetch();
    if ($result) {
        $val = $result['conf_value'];
        if (strpos($key, 'cookie') !== false) {
            $val = substr($val, 0, 30) . '...[已隐藏]';
        }
        echo "$key = $val\n";
    } else {
        echo "$key = [未配置]\n";
    }
}
