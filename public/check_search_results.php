<?php
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://127.0.0.1/api/tool/Qsearch');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['title'=>'后妈']));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);
$r = curl_exec($ch);
curl_close($ch);
$d = json_decode($r, true);
echo 'Search results: ' . count($d['data']) . ' items' . PHP_EOL;
if (!empty($d['data'])) {
    echo 'First 3 items:' . PHP_EOL;
    foreach (array_slice($d['data'], 0, 3) as $item) {
        echo 'Title: ' . ($item['title'] ?? '') . PHP_EOL;
        echo 'URL: ' . ($item['url'] ?? '') . PHP_EOL;
        echo '---' . PHP_EOL;
    }
}
