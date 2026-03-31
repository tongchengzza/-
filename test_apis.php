<?php
// Test external search APIs
$apis = [
    '15v5' => 'https://www.15v5.com/api/frontend/search?q=逐玉&limit=5',
    'kkkba' => 'https://m.kkkba.com/v/api/search',
];

foreach ($apis as $name => $url) {
    echo "=== Testing $name ===\n";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
    ]);
    
    $response = curl_exec($ch);
    $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    echo "URL: $url\n";
    echo "HTTP Code: $httpcode\n";
    echo "Response length: " . strlen($response) . "\n";
    
    if ($httpcode == 200 && strlen($response) > 100) {
        $data = json_decode($response, true);
        echo "JSON decoded: " . (is_array($data) ? 'YES' : 'NO') . "\n";
        if (isset($data['data']['list'])) {
            echo "Results: " . count($data['data']['list']) . "\n";
        } else if (isset($data['list'])) {
            echo "Results: " . count($data['list']) . "\n";
        }
    }
    echo "\n";
}
