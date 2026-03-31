<?php
$c = new mysqli('127.0.0.1', 'root', 'Xinyue@2026!db', 'xinyue_search', 3306);
$c->set_charset('utf8mb4');
if ($c->connect_error) { echo "Connect error: " . $c->connect_error; exit; }

// Get tables
$res = $c->query("SHOW TABLES");
echo "=== Tables in xinyue_search ===\n";
while ($row = $res->fetch_row()) { echo $row[0] . "\n"; }

// Get first 5 records from each table
$res2 = $c->query("SHOW TABLES");
while ($tbl = $res2->fetch_row()) {
    $t = $tbl[0];
    $r = $c->query("SELECT * FROM `$t` LIMIT 3");
    if ($r && $r->num_rows > 0) {
        echo "\n=== $t ===\n";
        $finfo = $r->fetch_fields();
        $fields = array_map(function($f) { return $f->name; }, $finfo);
        echo "Fields: " . implode(',', $fields) . "\n";
        while ($row = $r->fetch_assoc()) {
            echo json_encode($row, JSON_UNESCAPED_UNICODE) . "\n";
        }
    }
}
$c->close();
