<?php
require __DIR__.'/config/db_config.php';
$pdo = getDbConnection();

// Find Quark resources and check their URL format
$stmt = $pdo->query("SELECT source_id, title, url, is_type FROM qf_source WHERE is_type = 0 AND url LIKE '%quark%' LIMIT 5");
$quarkUrls = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "Quark resources in database:\n";
foreach ($quarkUrls as $r) {
    echo "ID: {$r['source_id']}\n";
    echo "Title: {$r['title']}\n";
    echo "URL: {$r['url']}\n";
    echo "is_type: {$r['is_type']}\n";
    echo "---\n";
}

// Also check what disk_types are returned from add.php
echo "\n\nSearching via add.php for '火影忍者'...\n";
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://127.0.0.1/add.php?search=火影忍者');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);
$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);
if ($data && isset($data['list_path'])) {
    $diskTypes = array_count_values(array_column($data['list_path'], 'disk_type'));
    echo "Disk types in add.php results:\n";
    foreach ($diskTypes as $type => $count) {
        echo "  $type: $count\n";
    }
}
