<?php
/**
 * 15v5搜索API代理 - 实时转存版
 */
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

$keyword = $_GET['q'] ?? $_POST['q'] ?? '';
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 6;

if (empty($keyword)) {
    echo json_encode(['code' => 400, 'msg' => '关键词不能为空']);
    exit;
}

// 先调用外部API获取搜索结果
$ch = curl_init();
$searchUrl = 'https://www.15v5.com/api/frontend/search?q=' . urlencode($keyword) . '&theme=btlm-V96&limit=' . $limit;

$headers = [
    'Accept: application/json',
    'Referer: https://www.15v5.com/obj.html',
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

if (!$data || $data['code'] !== 0 || !isset($data['data']['list'])) {
    echo json_encode(['code' => 500, 'msg' => '数据解析失败', 'data' => null]);
    exit;
}

// 对每个结果调用 save_url API 进行实时转存
$list = [];
foreach ($data['data']['list'] as $item) {
    $diskType = $item['driveType'] ?? 'quark';
    $shareLink = $item['shareLink'] ?? '';
    
    // 只允许夸克(quark)和百度(baidu)
    $allowedTypes = ['quark', 'baidu'];
    if (!in_array($diskType, $allowedTypes) || empty($shareLink)) {
        continue;
    }
    
    $title = $item['title'] ?? '';
    
    // 调用内部 save_url API 进行转存（使用表单格式，因为服务器 input() 不支持 JSON body）
    $saveData = http_build_query([
        'title' => $title,
        'url' => $shareLink,
        'stoken' => ''
    ]);
    
    $ch2 = curl_init('http://113.45.204.225/api/other/save_url');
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
        'url' => $finalUrl,
        'my_url' => $finalUrl,
        'disk_type' => $diskType,
        'disk_name' => $item['drive'] ?? ($diskType === 'quark' ? '夸克网盘' : '百度网盘'),
        'code' => '6666',
        'desc' => isset($item['desc']) ? mb_substr($item['desc'], 0, 150) : '',
        'cover' => $item['cover'] ?? '',
    ];
}

echo json_encode([
    'code' => 200,
    'msg' => 'success',
    'data' => $list,
    'total' => $data['data']['counts']['local'] ?? count($list),
    'source' => '15v5.com'
], JSON_UNESCAPED_UNICODE);
