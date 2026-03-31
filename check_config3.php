<?php
$pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=xinyue_search;charset=utf8mb4', 'root', 'Xinyue@2026!db');

echo "=== 当前搜索线路配置 ===\n";
$stmt = $pdo->query('SELECT id, name, type, pantype, status, weight, url FROM qf_api_list');
foreach ($stmt as $row) {
    echo "ID:{$row['id']} | 名称:{$row['name']} | 类型:{$row['type']} | 网盘:{$row['pantype']} | 状态:{$row['status']} | 权重:{$row['weight']}\n";
    echo "  URL: {$row['url']}\n\n";
}

echo "=== 系统配置 ===\n";
$keys = ['is_quan_zc', 'is_quan_type', 'quark_cookie', 'baidu_cookie'];
foreach ($keys as $key) {
    $stmt = $pdo->prepare('SELECT conf_value FROM qf_conf WHERE conf_key = ?');
    $stmt->execute([$key]);
    $r = $stmt->fetch();
    if ($key === 'quark_cookie' || $key === 'baidu_cookie') {
        echo "$key = " . (substr($r['conf_value'], 0, 30) ?? '[未配置]') . "...\n";
    } else {
        echo "$key = " . ($r['conf_value'] ?? '[未配置]') . "\n";
    }
}
