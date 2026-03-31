<?php
$conn = new mysqli('127.0.0.1', 'root', 'Xinyue@2026!db', 'xinyue_search', 3306);
if ($conn->connect_error) {
    die("Connection failed");
}

// Check Baidu storage folder config
$sql = "SELECT conf_key, conf_value FROM qf_conf WHERE conf_key IN ('baidu_cookie', 'baidu_file', 'baidu_file_time')";
$result = $conn->query($sql);
echo "=== Baidu Config ===\n";
while ($row = $result->fetch_assoc()) {
    $val = $row['conf_value'];
    if (strlen($val) > 50) {
        $val = substr($val, 0, 50) . '...';
    }
    echo "{$row['conf_key']}: {$val}\n";
}

$conn->close();
