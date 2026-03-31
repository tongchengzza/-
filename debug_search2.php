<?php
// Simple debug test to check API calls

$title = '逐玉';

// From database, the external API is:
// https://www.15v5.com/api/frontend/search?q={keyword}&theme=btlm-V96&limit=200

$apiUrl = 'https://www.15v5.com/api/frontend/search?q=' . urlencode($title) . '&theme=btlm-V96&limit=200';

echo "Calling: $apiUrl\n";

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
curl_close($ch);

echo "HTTP Code: $httpCode, Response length: " . strlen($response) . "\n";

if ($response) {
    $data = json_decode($response, true);
    if ($data && isset($data['data'])) {
        $list = $data['data'];
        if (isset($list['list'])) {
            $list = $list['list'];
        }
        
        if (is_array($list)) {
            echo "Found " . count($list) . " items\n";
            
            // Check first few items
            $count = 0;
            $baiduCount = 0;
            $quarkCount = 0;
            foreach ($list as $item) {
                $itemTitle = $item['title'] ?? '';
                $itemUrl = $item['url'] ?? $item['shareLink'] ?? '';
                $driveType = $item['driveType'] ?? '';
                
                if (empty($itemUrl)) continue;
                
                $count++;
                
                if (strpos($itemUrl, 'pan.baidu.com') !== false) $baiduCount++;
                if (strpos($itemUrl, 'quark.cn') !== false) $quarkCount++;
                
                if ($count <= 3) {
                    echo "Item $count:\n";
                    echo "  Title: " . substr($itemTitle, 0, 50) . "\n";
                    echo "  URL: $itemUrl\n";
                    echo "  DriveType: $driveType\n";
                }
            }
            echo "\nTotal with URLs: $count\n";
            echo "Baidu URLs: $baiduCount\n";
            echo "Quark URLs: $quarkCount\n";
        } else {
            echo "list is not an array: " . gettype($list) . "\n";
            echo "data.data content: " . substr(json_encode($list), 0, 200) . "\n";
        }
    } else {
        echo "No data key in response\n";
    }
} else {
    echo "Empty response\n";
}