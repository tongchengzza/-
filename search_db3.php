<?php
$c = new mysqli('127.0.0.1', 'root', 'Xinyue@2026!db', 'root', 3306);
$c->set_charset('utf8mb4');

// Search in qf_source for 闲鱼
$res = $c->query("SELECT source_id, title, description FROM qf_source WHERE title LIKE '%闲%' OR description LIKE '%闲%'");
echo "=== qf_source with 闲 ===\n";
while ($row = $res->fetch_assoc()) {
    echo "ID:{$row['source_id']} Title:{$row['title']} Desc:{$row['description']}\n";
}

// Also show first 10 source records
$res2 = $c->query("SELECT source_id, title, description FROM qf_source ORDER BY source_id DESC LIMIT 10");
echo "\n=== Last 10 qf_source records ===\n";
while ($row = $res2->fetch_assoc()) {
    echo "ID:{$row['source_id']} Title:{$row['title']} Desc:{$row['description']}\n";
}

$c->close();
