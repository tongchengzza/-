<?php
// Test the exact flow of callExternalApis
header('Content-Type: text/plain; charset=utf-8');

$title = '逐玉';

// Simulate what callExternalApis does
$apiUrl = 'https://www.15v5.com/api/frontend/search?q={keyword}&theme=btlm-V96&limit=200';
$apiHeaders = null; // external API might not have headers

echo "Step 1: Build URL\n";
$url = str_replace(['{keyword}', '{q}'], urlencode($title), $apiUrl);
echo "URL after keyword replace: $url\n\n";

echo "Step 2: Process fixed_params (should be skipped since NULL)\n";
$fixedParams = null;
if (!empty($fixedParams)) {
    $fixedParams = json_decode($fixedParams, true) ?? [];
    foreach ($fixedParams as $key => $value) {
        $url = str_replace('{' . $key . '}', urlencode($value), $url);
    }
}
echo "URL after fixed_params: $url\n\n";

echo "Step 3: Check for remaining placeholders\n";
if (strpos($url, '{keyword}') !== false || strpos($url, '{q}') !== false) {
    echo "FAIL: URL still has placeholders\n";
} else {
    echo "PASS: No placeholders\n\n";
}

echo "Step 4: Call HTTP GET\n";
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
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

echo "HTTP Code: $httpCode\n";
echo "Response length: " . strlen($response) . "\n\n";

echo "Step 5: Parse JSON\n";
$data = json_decode($response, true);
if (!$data || !isset($data['data'])) {
    echo "FAIL: No data key\n";
    exit;
}
echo "PASS: JSON parsed, data key exists\n\n";

echo "Step 6: Extract list\n";
$list = $data['data'];
if (isset($list['list'])) {
    $list = $list['list'];
}
echo "List type: " . gettype($list) . "\n";
echo "List count: " . (is_array($list) ? count($list) : 'N/A') . "\n\n";

if (!is_array($list)) {
    echo "FAIL: list is not an array\n";
    exit;
}

echo "Step 7: Process items\n";
$count = 0;
$addedUrls = [];
foreach ($list as $item) {
    $itemTitle = $item['title'] ?? $item['name'] ?? '';
    $itemUrl = $item['url'] ?? $item['shareLink'] ?? $item['link'] ?? '';
    $itemCode = $item['code'] ?? '';
    $diskType = $item['disk_type'] ?? $item['drive'] ?? 'quark';
    
    if (empty($itemUrl)) {
        continue;
    }
    
    // Simulate urlExists check
    $exists = false;
    $parsedUrlToCheck = parse_url($itemUrl);
    $checkPath = ($parsedUrlToCheck['scheme'] ?? '') . '://' . ($parsedUrlToCheck['host'] ?? '') . ($parsedUrlToCheck['path'] ?? '');
    
    foreach ($addedUrls as $existingUrl) {
        $parsedItem = parse_url($existingUrl);
        $itemPath = ($parsedItem['scheme'] ?? '') . '://' . ($parsedItem['host'] ?? '') . ($parsedItem['path'] ?? '');
        if ($checkPath === $itemPath) {
            $exists = true;
            break;
        }
    }
    
    if ($exists) {
        continue;
    }
    
    $addedUrls[] = $itemUrl;
    $count++;
    
    // Determine disk type
    $isQuark = (isset($item['driveType']) && $item['driveType'] === 'quark') || strpos($itemUrl, 'quark.cn') !== false;
    
    echo "Item $count:\n";
    echo "  title: " . substr($itemTitle, 0, 40) . "\n";
    echo "  url: $itemUrl\n";
    echo "  driveType: " . ($item['driveType'] ?? 'N/A') . "\n";
    echo "  isQuark: " . ($isQuark ? 'true' : 'false') . "\n";
    echo "  disk_type: " . ($isQuark ? 'quark' : 'baidu') . "\n";
    
    if ($count >= 5) {
        echo "... (truncated)\n";
        break;
    }
}

echo "\nTotal items processed: $count\n";
echo "Total unique URLs: " . count($addedUrls) . "\n";