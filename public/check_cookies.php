<?php
require_once __DIR__ . '/../config/db_config.php';
$pdo = getDbConnection();
$stmt = $pdo->query("SELECT conf_key, conf_value FROM qf_conf WHERE conf_key LIKE '%cookie%' OR conf_key LIKE '%baidu%' OR conf_key LIKE '%quark%'");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo $row['conf_key'] . ': ' . substr($row['conf_value'], 0, 50) . PHP_EOL;
}
