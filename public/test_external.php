<?php
// Test external API call directly
header('Content-Type: text/plain; charset=utf-8');

$title = '逐玉';
$apiUrl = 'https://www.15v5.com/api/frontend/search?q=' . urlencode($title) . '&theme=btlm-V96&limit=200';

echo "Testing external API call\n";
echo "URL: $apiUrl\n\n";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

$headers = [
    'Accept: application/json',
    'Referer: https://www.15v5.com/',
    'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
];
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

echo "HTTP Code: $httpCode\n";
if ($error) echo "CURL Error: $error\n";
echo "Response length: " . strlen($response) . "\n\n";

if ($response) {
    $data = json_decode($response, true);
    
    if (!$data) {
        echo "JSON decode failed\n";
        echo "First 500 chars: " . substr($response, 0, 500) . "\n";
    } else {
        echo "JSON decode OK\n";
        echo "Top keys: " . implode(', ', array_keys($data)) . "\n";
        
        if (isset($data['data'])) {
            $inner = $data['data'];
            echo "data.data keys: " . implode(', ', array_keys($inner)) . "\n";
            
            if (isset($inner['list'])) {
                $list = $inner['list'];
                echo "list count: " . count($list) . "\n";
                
                if (count($list) > 0) {
                    $first = $list[0];
                    echo "First item keys: " . implode(', ', array_keys($first)) . "\n";
                    echo "First item url: " . ($first['url'] ?? $first['shareLink'] ?? 'NOT FOUND') . "\n";
                }
            } else {
                echo "No 'list' key in data.data\n";
                echo "data.data is array: " . (is_array($inner) ? 'yes' : 'no') . "\n";
                if (is_array($inner)) {
                    echo "data.data count: " . count($inner) . "\n";
                }
            }
        } else {
            echo "No 'data' key in response\n";
        }
    }
} else {
    echo "Empty response\n";
}