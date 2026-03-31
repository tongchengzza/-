<?php
$pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=xinyue_search;charset=utf8mb4', 'root', 'Xinyue@2026!db');

// 检查字段是否已存在
$stmt = $pdo->query("SHOW COLUMNS FROM qf_source LIKE 'my_url'");
if ($stmt->fetch()) {
    echo "my_url 字段已存在" . PHP_EOL;
} else {
    $sql = "ALTER TABLE qf_source ADD COLUMN my_url VARCHAR(500) DEFAULT '' COMMENT '用户转存后的分享链接'";
    $pdo->exec($sql);
    echo "添加 my_url 字段成功" . PHP_EOL;
}

$stmt = $pdo->query("SHOW COLUMNS FROM qf_source LIKE 'my_code'");
if ($stmt->fetch()) {
    echo "my_code 字段已存在" . PHP_EOL;
} else {
    $sql = "ALTER TABLE qf_source ADD COLUMN my_code VARCHAR(20) DEFAULT '' COMMENT '用户转存后的提取码'";
    $pdo->exec($sql);
    echo "添加 my_code 字段成功" . PHP_EOL;
}

// 验证
echo PHP_EOL . "=== qf_source 表现有字段 ===" . PHP_EOL;
$stmt = $pdo->query("SHOW COLUMNS FROM qf_source");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo $row['Field'] . PHP_EOL;
}
?>