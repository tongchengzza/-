<?php
$c = new mysqli('127.0.0.1', 'root', 'Xinyue@2026!db', 'root', 3306);
$c->set_charset('utf8mb4');

// Get ALL qf_conf records (including empty ones)
$res = $c->query("SELECT * FROM qf_conf ORDER BY conf_id");
echo "=== ALL qf_conf records ===\n";
while ($row = $res->fetch_assoc()) {
    echo "ID:{$row['conf_id']} Key:{$row['conf_key']} Title:{$row['conf_title']} Value:{$row['conf_value']}\n";
}

// Search ALL columns in ALL tables for 闲
echo "\n=== Searching for 闲 in ALL tables ===\n";
$all_res = $c->query("SELECT table_name FROM information_schema.COLUMNS WHERE table_schema = 'root'");
while ($tbl = $all_res->fetch_assoc()) {
    $tbl_name = $tbl['table_name'];
    $col_res = $c->query("SELECT COLUMN_NAME FROM information_schema.COLUMNS WHERE table_schema = 'root' AND table_name = '$tbl_name' AND DATA_TYPE IN ('varchar','text','char','longtext')");
    $cols = [];
    while ($col = $col_res->fetch_assoc()) { $cols[] = $col['COLUMN_NAME']; }
    if (empty($cols)) continue;
    foreach ($cols as $col) {
        $r = $c->query("SELECT * FROM `$tbl_name` WHERE `$col` LIKE '%闲%' LIMIT 1");
        if ($r && $r->num_rows > 0) {
            echo "FOUND in $tbl_name.$col\n";
        }
    }
}

$c->close();
