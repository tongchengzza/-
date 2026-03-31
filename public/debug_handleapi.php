<?php
/**
 * 追踪 handleApi
 */

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/db_config.php';
require_once __DIR__ . '/../app/common.php';

use Lizhichao\Word\VicWord;

// 模拟 handleApi
$title = '后妈';

// 获取 line 配置
$pdo = getDbConnection();
$stmt = $pdo->query("SELECT * FROM qf_api_list WHERE status=1 AND pantype=0 ORDER BY weight DESC LIMIT 1");
$line = $stmt->fetch(PDO::FETCH_ASSOC);

echo "Line config:\n";
echo "Name: {$line['name']}\n";
echo "URL: {$line['url']}\n";
echo "Method: {$line['method']}\n";
echo "Count: {$line['count']}\n\n";

if (!$line) {
    die("No API line found\n");
}

// 模拟 handleApi 的逻辑
$type = $line['pantype'];
$maxCount = $line['count'];

$url = $line['url'];
$method = strtoupper($line['method']);
$headers = json_decode($line['headers'], true) ?? [];
$params = json_decode($line['fixed_params'], true) ?? [];

// 替换 {keyword}
foreach ($params as &$val) {
    $val = str_replace('{keyword}', $title, $val);
}

echo "After replacement:\n";
echo "Params: " . json_encode($params) . "\n\n";

$headerArr = [];
foreach ($headers as $k => $v) {
    $headerArr[] = "$k: $v";
}

$queryParams = $method === 'GET' ? $params : [];

// 发送请求
if ($method === 'POST' && !empty($params)) {
    $postData = http_build_query($params);
    $result = curlHelper($url, $method, $postData, $headerArr, $queryParams);
} else {
    $result = curlHelper($url, $method, null, $headerArr, $queryParams);
}

echo "API response length: " . strlen($result['body']) . " bytes\n\n";

$fieldMap = json_decode($line['field_map'], true);
$response = json_decode($result['body'], true);

// 提取
$listPath = explode('.', $fieldMap['list_path'] ?? '');
$listData = $response;
echo "Navigating list_path: " . implode(' -> ', $listPath) . "\n";

foreach ($listPath as $key) {
    if (isset($listData[$key])) {
        $listData = $listData[$key];
        echo "Found key '$key', now have " . count($listData) . " items\n";
    } else {
        echo "Key '$key' not found in response!\n";
        echo "Available keys: " . implode(', ', array_keys($response)) . "\n";
        exit;
    }
}

echo "\nTotal items: " . count($listData) . "\n";

$fields = $fieldMap['fields'] ?? [];
$results = [];
foreach ($listData as $idx => $item) {
    $row = [];
    foreach ($fields as $targetKey => $sourcePath) {
        $value = $item;
        foreach (explode('.', $sourcePath) as $p) {
            $value = $value[$p] ?? null;
        }
        $row[$targetKey] = $value;
    }
    
    // 检查 url 是否有效
    if (!empty($row['url'])) {
        $results[] = $row;
        if ($idx < 3) {
            echo "Item $idx: title=" . substr($row['title'], 0, 30) . "... url=" . substr($row['url'], 0, 50) . "...\n";
        }
    } else {
        echo "Item $idx: EMPTY URL, fields: " . json_encode(array_keys($item)) . "\n";
    }
}

echo "\nFinal results with URL: " . count($results) . "\n";
