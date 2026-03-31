<?php
$c = new mysqli('127.0.0.1', 'root', 'Xinyue@2026!db', '', 3306);
$c->set_charset('utf8mb4');
$r = $c->query('SHOW DATABASES');
echo "=== Databases ===\n";
while ($row = $r->fetch_assoc()) { echo $row['Database'] . "\n"; }

$r2 = $c->query("SELECT conf_id, conf_key, conf_value FROM `root`.`qf_conf`");
echo "\n=== qf_conf records ===\n";
while ($row = $r2->fetch_assoc()) {
    echo "ID:" . $row['conf_id'] . " Key:" . $row['conf_key'] . " Val:" . $row['conf_value'] . "\n";
}
$c->close();
