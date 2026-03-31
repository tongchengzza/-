<?php
/**
 * 直接测试 handleApi
 */

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/db_config.php';
require_once __DIR__ . '/../app/common.php';

// 获取 line 配置
$pdo = getDbConnection();
$stmt = $pdo->query("SELECT * FROM qf_api_list WHERE status=1 AND pantype=0 ORDER BY weight DESC LIMIT 1");
$line = $stmt->fetch(PDO::FETCH_ASSOC);

echo "Line config:\n";
echo json_encode($line, JSON_UNESCAPED_UNICODE) . "\n\n";

// 模拟 handleApi 的逻辑
$title = '后妈';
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

echo "After replacement, params: " . json_encode($params) . "\n";
echo "Method: $method\n";

// GET 请求
$queryParams = $method === 'GET' ? $params : [];
echo "Query params: " . json_encode($queryParams) . "\n";

$headerArr = [];
foreach ($headers as $k => $v) {
    $headerArr[] = "$k: $v";
}

// 实际请求
if ($method === 'POST' && !empty($params)) {
    $postData = http_build_query($params);
    $result = curlHelper($url, $method, $postData, $headerArr, $queryParams);
} else {
    $result = curlHelper($url, $method, null, $headerArr, $queryParams);
}

echo "\nAPI Response (first 500 chars):\n";
echo substr($result['body'], 0, 500) . "\n\n";

$fieldMap = json_decode($line['field_map'], true);
$response = json_decode($result['body'], true);

// 提取
$listPath = explode('.', $fieldMap['list_path'] ?? '');
$listData = $response;
foreach ($listPath as $key) {
    if (isset($listData[$key])) {
        $listData = $listData[$key];
    } else {
        echo "list_path extraction failed at key: $key\n";
        exit;
    }
}

echo "Extracted list count: " . count($listData) . "\n";

$fields = $fieldMap['fields'] ?? [];
$results = [];
foreach ($listData as $item) {
    $row = [];
    foreach ($fields as $targetKey => $sourcePath) {
        $value = $item;
        foreach (explode('.', $sourcePath) as $p) {
            $value = $value[$p] ?? null;
        }
        $row[$targetKey] = $value;
    }
    if (!empty($row['url'])) {
        $results[] = $row;
    }
}

echo "Final results with URL: " . count($results) . "\n";
if (!empty($results)) {
    echo "First result: " . json_encode($results[0], JSON_UNESCAPED_UNICODE) . "\n";
}
