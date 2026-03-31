<?php
$c = new mysqli('127.0.0.1', 'root', 'Xinyue@2026!db', 'root', 3306);
$c->set_charset('utf8mb4');

// Search in qf_source for any text containing relevant keywords
$search_terms = ['闲', '咸鱼', 'xianyu'];
foreach ($search_terms as $term) {
    $res = $c->query("SELECT source_id, title, description, content FROM qf_source WHERE title LIKE '%" . $c->real_escape_string($term) . "%' OR description LIKE '%" . $c->real_escape_string($term) . "%' OR content LIKE '%" . $c->real_escape_string($term) . "%'");
    echo "=== Searching for '$term' in qf_source ===\n";
    if ($res->num_rows == 0) echo "Not found\n";
    while ($row = $res->fetch_assoc()) {
        echo "ID:{$row['source_id']} Title:{$row['title']} Desc:{$row['description']}\n";
    }
}

// Search all conf values
echo "\n=== All qf_conf non-empty values ===\n";
$res2 = $c->query("SELECT conf_id, conf_key, conf_value FROM qf_conf WHERE conf_value IS NOT NULL AND conf_value != ''");
while ($row = $res2->fetch_assoc()) {
    echo "{$row['conf_key']} = {$row['conf_value']}\n";
}

// Check qf_days table
echo "\n=== qf_days table ===\n";
$res3 = $c->query("SELECT * FROM qf_days LIMIT 5");
while ($row = $res3->fetch_assoc()) {
    print_r($row);
}

$c->close();
