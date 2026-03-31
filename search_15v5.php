<?php
/**
 * 调用参考网站15v5的搜索API
 */

header('Content-Type: application/json; charset=utf-8');

$keyword = isset($_GET['q']) ? $_GET['q'] : (isset($_POST['q']) ? $_POST['q'] : '');
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 10;

if (empty($keyword)) {
    echo json_encode(['code' => 400, 'msg' => '关键词不能为空']);
    exit;
}

$ch = curl_init();
$url = 'https://www.15v5.com/api/frontend/search?q=' . urlencode($keyword) . '&theme=btlm-V96&limit=' . $limit;

$headers = [
    'Accept: application/json',
    'Referer: https://www.15v5.com/obj.html',
    'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
];

curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode !== 200) {
    echo json_encode(['code' => $httpCode, 'msg' => 'API请求失败', 'data' => null]);
    exit;
}

$data = json_decode($response, true);

if (!$data || $data['code'] !== 0) {
    echo json_encode(['code' => 500, 'msg' => '数据解析失败', 'data' => null]);
    exit;
}

// 转换数据格式
$list = [];
if (isset($data['data']['list']) && is_array($data['data']['list'])) {
    foreach ($data['data']['list'] as $item) {
        $list[] = [
            'title' => $item['title'] ?? '',
            'url' => $item['shareLink'] ?? '',
            'disk_type' => $item['driveType'] ?? 'baidu',
            'disk_name' => $item['drive'] ?? '百度网盘',
            'code' => $item['shareCode'] ?? '',
            'desc' => isset($item['desc']) ? mb_substr($item['desc'], 0, 100) : '',
            'cover' => $item['cover'] ?? '',
        ];
    }
}

echo json_encode([
    'code' => 200,
    'msg' => 'success',
    'data' => [
        'list' => $list,
        'total' => $data['data']['counts']['local'] ?? 0,
    ]
]);
