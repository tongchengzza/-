<?php
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://127.0.0.1/api/tool/Qsearch');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['title'=>'闪婚']));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);
$r = curl_exec($ch);
curl_close($ch);
$data = json_decode($r, true);
echo "Count: " . count($data['data'] ?? []) . "\n";
if (!empty($data['data'])) {
    foreach (array_slice($data['data'], 0, 3) as $item) {
        echo "  - {$item['title']}: {$item['url']}\n";
    }
}
