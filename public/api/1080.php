<?php
/**
 * 1080搜索API代理
 */
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

$keyword = $_GET['q'] ?? $_POST['q'] ?? '';
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 10;

if (empty($keyword)) {
    echo json_encode(['code' => 400, 'msg' => '关键词不能为空']);
    exit;
}

// 调用外部API
$ch = curl_init();
$searchUrl = 'https://1080api.com/api/search?q=' . urlencode($keyword) . '&limit=' . $limit;

$headers = [
    'Accept: application/json',
    'Referer: https://1080api.com/',
    'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36'
];

curl_setopt($ch, CURLOPT_URL, $searchUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($response === false || $httpCode !== 200) {
    echo json_encode(['code' => 500, 'msg' => '请求失败', 'data' => []]);
    exit;
}

$data = json_decode($response, true);

if (!$data || !isset($data['data']) || !is_array($data['data'])) {
    echo json_encode(['code' => 500, 'msg' => '数据解析失败', 'data' => []]);
    exit;
}

$list = [];
foreach ($data['data'] as $item) {
    $title = $item['title'] ?? '';
    $shareLink = $item['url'] ?? $item['shareLink'] ?? '';
    $diskType = $item['type'] ?? 'quark';
    
    if (empty($shareLink)) continue;
    
    // 标准化网盘类型
    if (strpos($shareLink, 'pan.baidu.com') !== false) {
        $diskType = 'baidu';
    } elseif (strpos($shareLink, 'quark.cn') !== false) {
        $diskType = 'quark';
    }
    
    $list[] = [
        'title' => $title,
        'url' => $shareLink,
        'disk_type' => $diskType,
    ];
}

echo json_encode([
    'code' => 200,
    'msg' => 'success',
    'data' => $list,
    'source' => '1080api'
], JSON_UNESCAPED_UNICODE);