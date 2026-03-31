<?php
$c = new mysqli('127.0.0.1', 'root', 'Xinyue@2026!db', 'root', 3306);
$c->set_charset('utf8mb4');

// Check all tables in the database
$res = $c->query("SHOW TABLES");
$tables = [];
while ($row = $res->fetch_row()) { $tables[] = $row[0]; }

echo "Tables: " . implode(', ', $tables) . "\n\n";

// Search in source_category for 闲
$res2 = $c->query("SELECT * FROM qf_source_category");
echo "=== qf_source_category ===\n";
while ($row = $res2->fetch_assoc()) {
    print_r($row);
}

// Search in api_list
$res3 = $c->query("SELECT * FROM qf_api_list LIMIT 10");
echo "\n=== qf_api_list ===\n";
while ($row = $res3->fetch_assoc()) {
    print_r($row);
}

$c->close();
