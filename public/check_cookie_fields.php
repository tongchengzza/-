<?php
require_once __DIR__ . '/../config/db_config.php';

$pdo = getDbConnection();
$stmt = $pdo->prepare("SELECT conf_value FROM qf_conf WHERE conf_key = 'baidu_cookie'");
$stmt->execute();
$cookie = $stmt->fetchColumn();

// 检查关键字段
$fields = ['BDUSS', 'STOKEN', 'PANPSC', 'csrfToken'];
foreach ($fields as $field) {
    if (strpos($cookie, $field) !== false) {
        echo "✅ $field 存在\n";
    } else {
        echo "❌ $field 缺失\n";
    }
}
