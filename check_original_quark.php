<?php
require __DIR__.'/config/db_config.php';
$pdo = getDbConnection();

// Check all is_type values in the database
echo "All resources by is_type (including non-user):\n";
$sql = "SELECT is_type, COUNT(*) as cnt FROM qf_source GROUP BY is_type ORDER BY cnt DESC";
$results = $pdo->query($sql);
foreach($results as $r) {
    $typeName = $r['is_type'] == 0 ? '夸克' : ($r['is_type'] == 2 ? '百度' : ($r['is_type'] == 1 ? '阿里' : '其他'));
    echo "  is_type={$r['is_type']}({$typeName}): {$r['cnt']}\n";
}

echo "\nUser resources (is_user=1) by is_type:\n";
$sql = "SELECT is_type, COUNT(*) as cnt FROM qf_source WHERE is_user=1 GROUP BY is_type ORDER BY cnt DESC";
$results = $pdo->query($sql);
foreach($results as $r) {
    $typeName = $r['is_type'] == 0 ? '夸克' : ($r['is_type'] == 2 ? '百度' : ($r['is_type'] == 1 ? '阿里' : '其他'));
    echo "  is_type={$r['is_type']}({$typeName}): {$r['cnt']}\n";
}
