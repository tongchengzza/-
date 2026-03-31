<?php
require __DIR__.'/config/db_config.php';
$pdo = getDbConnection();

// Search for "后妈" and check what disk types are in results
$keyword = '后妈';
$sql = "SELECT title, is_type, my_url, my_code FROM qf_source WHERE is_user=1 AND title LIKE '%{$keyword}%' LIMIT 10";
$results = $pdo->query($sql);

echo "Search results for '后妈':\n";
foreach($results as $r) {
    $typeName = $r['is_type'] == 0 ? '夸克' : ($r['is_type'] == 2 ? '百度' : '其他');
    echo "  - {$r['title']} | is_type={$r['is_type']}({$typeName})\n";
}
