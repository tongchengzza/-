<?php
/**
 * 温情盘搜(wqso.top)搜索API代理 - 实时转存版
 */
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

$keyword = $_GET['q'] ?? $_POST['q'] ?? '';
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 6;

if (empty($keyword)) {
    echo json_encode(['code' => 400, 'msg' => '关键词不能为空', 'data' => null]);
    exit;
}

// 调用温情盘搜API
$ch = curl_init();
$searchUrl = 'https://wqso.top/api/search?q=' . urlencode($keyword) . '&limit=' . $limit;

$headers = [
    'Accept: application/json',
    'Referer: https://wqso.top/',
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
    echo json_encode(['code' => 500, 'msg' => '请求失败', 'data' => null]);
    exit;
}

$response = mb_convert_encoding($response, 'UTF-8', 'UTF-8,GBK,GB2312');
$data = json_decode($response, true);

if (!$data || $data['code'] !== 200 || !isset($data['data']['items'])) {
    echo json_encode(['code' => 500, 'msg' => '数据解析失败', 'data' => null]);
    exit;
}

$items = $data['data']['items'];
$list = [];

foreach ($items as $item) {
    $title = $item['title'] ?? $item['name'] ?? '';
    $shareLink = $item['url'] ?? '';
    
    if (empty($shareLink)) {
        continue;
    }
    
    // is_type: 0=夸克, 2=百度
    $isType = $item['is_type'] ?? 0;
    $diskType = $isType == 2 ? 'baidu' : 'quark';
    
    // 从URL提取提取码
    $code = '';
    if (preg_match('/pwd=([^&\s]+)/', $shareLink, $pwdMatch)) {
        $code = trim($pwdMatch[1]);
    }
    
    // 调用内部 save_url API 进行转存
    $saveData = http_build_query([
        'title' => $title,
        'url' => $shareLink,
        'stoken' => ''
    ]);
    
    $ch2 = curl_init('http://127.0.0.1/api/other/save_url');
    curl_setopt($ch2, CURLOPT_POST, true);
    curl_setopt($ch2, CURLOPT_POSTFIELDS, $saveData);
    curl_setopt($ch2, CURLOPT_HTTPHEADER, ['Content-Type: application/x-www-form-urlencoded']);
    curl_setopt($ch2, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch2, CURLOPT_TIMEOUT, 30);
    curl_setopt($ch2, CURLOPT_SSL_VERIFYPEER, false);
    
    $saveResponse = curl_exec($ch2);
    curl_close($ch2);
    
    $saveResult = json_decode($saveResponse, true);
    
    // 使用转存后的URL（如果有的话）
    if (!empty($saveResult['data']['url'])) {
        $finalUrl = $saveResult['data']['url'];
    } else {
        // 转存失败，使用原始链接
        $finalUrl = $shareLink;
    }
    
    $list[] = [
        'title' => $title,
        'url' => $shareLink,
        'my_url' => $finalUrl,
        'disk_type' => $diskType,
        'disk_name' => $diskType === 'quark' ? '夸克网盘' : '百度网盘',
        'code' => $code,
        'desc' => '',
        'cover' => '',
        'source' => 'wqso.top'
    ];
}

echo json_encode([
    'code' => 200,
    'msg' => 'success',
    'data' => $list,
    'total' => $data['data']['total_result'] ?? count($list),
    'source' => 'wqso.top'
], JSON_UNESCAPED_UNICODE);
