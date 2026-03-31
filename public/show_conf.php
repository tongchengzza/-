<?php
$conn = new mysqli('127.0.0.1', 'root', 'root', 'xinyue_search');
if ($conn->connect_error) {
    die("数据库连接失败: " . $conn->connect_error);
}

$result = $conn->query("SELECT conf_key, conf_value FROM qf_conf");
echo "qf_conf 表所有配置:\n";
while ($row = $result->fetch_assoc()) {
    $val = $row['conf_value'];
    echo "{$row['conf_key']} = " . (strlen($val) > 80 ? substr($val, 0, 80) . '...' : $val) . "\n";
}

$conn->close();
