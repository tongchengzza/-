<?php
require __DIR__.'/config/db_config.php';
$pdo = getDbConnection();

// Get table structure
$cols = $pdo->query("SHOW COLUMNS FROM qf_source");
echo "Table columns:\n";
foreach($cols as $c) {
    echo "  - " . $c['Field'] . " (" . $c['Type'] . ")\n";
}

echo "\nDisk type counts (is_type):\n";
$results = $pdo->query("SELECT is_type, COUNT(*) as cnt FROM qf_source WHERE is_user=1 GROUP BY is_type");
foreach($results as $r) {
    echo "  is_type=" . $r['is_type'] . ": " . $r['cnt'] . "\n";
}
