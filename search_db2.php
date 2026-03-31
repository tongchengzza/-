<?php
$c = new mysqli('127.0.0.1', 'root', 'Xinyue@2026!db', 'root', 3306);
$c->set_charset('utf8mb4');

// Search for 闲鱼 in all tables
$res = $c->query("SELECT table_name FROM information_schema.COLUMNS WHERE table_schema = 'root' AND column_name IN ('conf_value', 'title', 'content', 'description', 'footer_dec', 'footer_copyright', 'app_links')");
while ($row = $res->fetch_assoc()) {
    echo "Table: {$row['table_name']}\n";
}

// Search in conf_value for 闲
$res2 = $c->query("SELECT conf_id, conf_key, conf_value FROM qf_conf");
echo "\n=== Searching for 闲 in qf_conf ===\n";
while ($row = $res2->fetch_assoc()) {
    if (mb_strpos($row['conf_value'], '闲') !== false) {
        echo "Found! ID:{$row['conf_id']} Key:{$row['conf_key']} Val:{$row['conf_value']}\n";
    }
}

// Also check other text fields
$res3 = $c->query("SELECT conf_id, conf_key, conf_value, conf_title FROM qf_conf WHERE conf_title LIKE '%闲%' OR conf_key LIKE '%app_name%' OR conf_key LIKE '%app_subname%' OR conf_key LIKE '%footer%' OR conf_key LIKE '%links%'");
echo "\n=== Related config keys ===\n";
while ($row = $res3->fetch_assoc()) {
    echo "ID:{$row['conf_id']} Key:{$row['conf_key']} Title:{$row['conf_title']} Val:{$row['conf_value']}\n";
}

$c->close();
