<?php
// Debug test to trace through callExternalApis logic

error_reporting(E_ALL);
ini_set('display_errors', 1);

require __DIR__ . '/vendor/autoload.php';
\think\facade\Db::setConfig([
    'type'     => 'mysql',
    'hostname' => '127.0.0.1',
    'database' => 'xinyue_search',
    'username' => 'root',
    'password' => 'root',
    'hostport' => '3306',
    'charset'  => 'utf8mb4',
]);

$apiListModel = new \app\model\ApiList();
$apis = $apiListModel->where('status', 1)
    ->order('weight', 'desc')
    ->select()
    ->toArray();

echo "Found " . count($apis) . " APIs:\n";
foreach ($apis as $api) {
    echo "- {$api['name']}: {$api['url']} (type={$api['type']}, weight={$api['weight']})\n";
}

$title = '逐玉';
$results = [];
$addedUrls = [];

foreach ($apis as $api) {
    if ($api['type'] !== 'api' || empty($api['url'])) {
        echo "Skipping {$api['name']}: not an API or empty URL\n";
        continue;
    }
    
    // 跳过本地API
    $apiUrl = strtolower($api['url']);
    if (strpos($apiUrl, '127.0.0.1') !== false || strpos($apiUrl, 'localhost') !== false) {
        echo "Skipping {$api['name']}: local API\n";
        continue;
    }
    
    // 构建API URL
    $url = str_replace(['{keyword}', '{q}'], urlencode($title), $api['url']);
    
    // 处理固定参数
    $fixedParams = [];
    if (!empty($api['fixed_params'])) {
        $fixedParams = json_decode($api['fixed_params'], true) ?? [];
        foreach ($fixedParams as $key => $value) {
            $url = str_replace('{' . $key . '}', urlencode($value), $url);
        }
    }
    
    // 检查是否还有未替换的占位符
    if (strpos($url, '{keyword}') !== false || strpos($url, '{q}') !== false) {
        echo "Skipping {$api['name']}: URL still has placeholders after replacement: $url\n";
        continue;
    }
    
    echo "Calling {$api['name']}: $url\n";
    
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
    
    echo "  HTTP Code: $httpCode, Response length: " . strlen($response) . "\n";
    
    if (empty($response)) {
        echo "  Skipping: empty response\n";
        continue;
    }
    
    $data = json_decode($response, true);
    if (!$data || !isset($data['data'])) {
        echo "  Skipping: no data key in response\n";
        continue;
    }
    
    // 提取资源列表
    $list = $data['data'];
    if (isset($list['list'])) {
        $list = $list['list'];
    }
    
    if (!is_array($list)) {
        echo "  Skipping: list is not an array, type=" . gettype($list) . "\n";
        continue;
    }
    
    echo "  Found " . count($list) . " items in list\n";
    
    $count = 0;
    foreach ($list as $item) {
        $itemTitle = $item['title'] ?? $item['name'] ?? '';
        $itemUrl = $item['url'] ?? $item['shareLink'] ?? $item['link'] ?? '';
        
        if (empty($itemUrl)) {
            continue;
        }
        
        $count++;
        if ($count <= 3) {
            echo "  Item $count: title=" . substr($itemTitle, 0, 30) . ", url=$itemUrl\n";
        }
    }
    echo "  Total items with URLs: $count\n";
    
    if ($count > 0) {
        $results[] = ['api' => $api['name'], 'count' => $count];
    }
}

echo "\nResults summary:\n";
print_r($results);