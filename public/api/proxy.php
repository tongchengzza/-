<?php
/**
 * 通用API代理 - 转发外部API请求，避免403问题
 */
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

$keyword = $_GET['q'] ?? $_GET['keyword'] ?? '';
$source = $_GET['source'] ?? '';
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 10;

if (empty($keyword)) {
    echo json_encode(['code' => 400, 'msg' => '关键词不能为空', 'data' => []]);
    exit;
}

// API配置
$apis = [
    '15v5' => [
        'url' => 'https://www.15v5.com/api/frontend/search?q={keyword}&theme=btlm-V96&limit=' . $limit,
        'headers' => [
            'Accept: application/json',
            'Referer: https://www.15v5.com/obj.html',
            'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
        ]
    ],
    // 可以添加更多API源...
];

// 获取要调用的API
if ($source && isset($apis[$source])) {
    $apiConfig = $apis[$source];
} else {
    // 默认使用15v5
    $apiConfig = $apis['15v5'];
    $source = '15v5';
}

$url = str_replace(['{keyword}', '{q}'], urlencode($keyword), $apiConfig['url']);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, $apiConfig['headers'] ?? []);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode !== 200 || empty($response)) {
    echo json_encode(['code' => 500, 'msg' => 'API请求失败', 'http_code' => $httpCode, 'data' => []]);
    exit;
}

$data = json_decode($response, true);
if (!$data) {
    echo json_encode(['code' => 500, 'msg' => '数据解析失败', 'data' => []]);
    exit;
}

// 标准化返回格式
$results = [];
if (isset($data['data']['list']) && is_array($data['data']['list'])) {
    foreach ($data['data']['list'] as $item) {
        $shareLink = $item['shareLink'] ?? '';
        if (empty($shareLink)) continue;
        
        $diskType = $item['driveType'] ?? 'quark';
        if (strpos($shareLink, 'pan.baidu.com') !== false) {
            $diskType = 'baidu';
        } elseif (strpos($shareLink, 'quark.cn') !== false) {
            $diskType = 'quark';
        }
        
        $results[] = [
            'title' => $item['title'] ?? '',
            'url' => $shareLink,
            'disk_type' => $diskType,
            'driveType' => $diskType,
            'source' => $source
        ];
    }
}

echo json_encode([
    'code' => 200,
    'msg' => 'success',
    'data' => $results,
    'total' => count($results),
    'source' => $source
], JSON_UNESCAPED_UNICODE);