<?php
/**
 * 15v5搜索API代理
 */
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

$keyword = $_GET['q'] ?? $_POST['q'] ?? '';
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
    'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36'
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
    echo json_encode(['code' => $httpCode, 'msg' => '请求失败', 'data' => null]);
    exit;
}

$data = json_decode($response, true);
if (!$data || $data['code'] !== 0) {
    echo json_encode(['code' => 500, 'msg' => '数据解析失败', 'data' => null]);
    exit;
}

// 转换数据格式，只保留百度和夸克
$list = [];
if (isset($data['data']['list']) && is_array($data['data']['list'])) {
    foreach ($data['data']['list'] as $item) {
        $diskType = $item['driveType'] ?? 'quark';
        $shareLink = $item['shareLink'] ?? '';
        
        // 只允许夸克(quark)和百度(baidu)，过滤掉UC(uc)和迅雷(xunlei)
        $allowedTypes = ['quark', 'baidu'];
        if (!in_array($diskType, $allowedTypes)) {
            continue; // 跳过UC和迅雷
        }
        
        // 生成统一提取码
        $code = !empty($item['shareCode']) ? $item['shareCode'] : '6666';
        
        $list[] = [
            'title' => $item['title'] ?? '',
            'url' => $shareLink,
            'disk_type' => $diskType,
            'disk_name' => $item['drive'] ?? ($diskType === 'quark' ? '夸克网盘' : '百度网盘'),
            'code' => $code,
            'desc' => isset($item['desc']) ? mb_substr($item['desc'], 0, 150) : '',
            'cover' => $item['cover'] ?? '',
        ];
    }
}

echo json_encode([
    'code' => 200,
    'msg' => 'success',
    'data' => $list,
    'total' => $data['data']['counts']['local'] ?? count($list),
    'source' => '15v5.com'
], JSON_UNESCAPED_UNICODE);
