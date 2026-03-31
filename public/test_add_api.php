<?php
/**
 * 测试 add.php API
 */

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://127.0.0.1/add.php?search=' . urlencode('后妈'));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$r = curl_exec($ch);
curl_close($ch);

$data = json_decode($r, true);
echo "Total results: " . ($data['meta']['total_results'] ?? 0) . "\n\n";

if (!empty($data['list_path'])) {
    foreach (array_slice($data['list_path'], 0, 3) as $item) {
        echo "Title: " . ($item['title'] ?? '') . "\n";
        echo "URL: " . ($item['url'] ?? '') . "\n";
        echo "Disk: " . ($item['disk_name'] ?? '') . "\n";
        echo "---\n";
    }
}
