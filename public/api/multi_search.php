<?php
/**
 * 多源搜索API
 * 同时查询多个搜索源，返回合并结果
 */
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

$keyword = $_GET['q'] ?? $_POST['q'] ?? '';
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 20;
$source = $_GET['source'] ?? 'all'; // all, baidu, quark

if (empty($keyword)) {
    echo json_encode(['code' => 400, 'msg' => '关键词不能为空', 'data' => []]);
    exit;
}

$results = [];

// 源1: 15v5搜索
$ch1 = curl_init();
$url1 = 'https://www.15v5.com/api/frontend/search?q=' . urlencode($keyword) . '&theme=btlm-V96&limit=' . $limit;
curl_setopt($ch1, CURLOPT_URL, $url1);
curl_setopt($ch1, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch1, CURLOPT_TIMEOUT, 15);
curl_setopt($ch1, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch1, CURLOPT_HTTPHEADER, [
    'Accept: application/json',
    'Referer: https://www.15v5.com/obj.html',
    'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
]);

$resp1 = curl_exec($ch1);
$code1 = curl_getinfo($ch1, CURLINFO_HTTP_CODE);
curl_close($ch1);

if ($code1 === 200 && $resp1) {
    $data1 = json_decode($resp1, true);
    if ($data1 && isset($data1['data']['list'])) {
        foreach ($data1['data']['list'] as $item) {
            $shareLink = $item['shareLink'] ?? '';
            $diskType = $item['driveType'] ?? 'quark';
            
            if (empty($shareLink)) continue;
            
            // 根据source过滤
            if ($source === 'baidu' && strpos($shareLink, 'pan.baidu.com') === false) continue;
            if ($source === 'quark' && strpos($shareLink, 'quark.cn') === false) continue;
            
            // 标准化
            if (strpos($shareLink, 'pan.baidu.com') !== false) $diskType = 'baidu';
            elseif (strpos($shareLink, 'quark.cn') !== false) $diskType = 'quark';
            
            $results[] = [
                'title' => $item['title'] ?? '',
                'url' => $shareLink,
                'disk_type' => $diskType,
                'driveType' => $diskType,
                'source' => '15v5'
            ];
        }
    }
}

// 源2: 备用API (可以添加更多)
$ch2 = curl_init();
$url2 = 'http://127.0.0.1/api/15v5.php?q=' . urlencode($keyword) . '&limit=' . $limit;
curl_setopt($ch2, CURLOPT_URL, $url2);
curl_setopt($ch2, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch2, CURLOPT_TIMEOUT, 15);
curl_setopt($ch2, CURLOPT_SSL_VERIFYPEER, false);

$resp2 = curl_exec($ch2);
$code2 = curl_getinfo($ch2, CURLINFO_HTTP_CODE);
curl_close($ch2);

if ($code2 === 200 && $resp2) {
    $data2 = json_decode($resp2, true);
    if ($data2 && isset($data2['data']) && is_array($data2['data'])) {
        foreach ($data2['data'] as $item) {
            $shareLink = $item['url'] ?? '';
            $diskType = $item['disk_type'] ?? 'quark';
            
            if (empty($shareLink)) continue;
            
            // 根据source过滤
            if ($source === 'baidu' && strpos($shareLink, 'pan.baidu.com') === false) continue;
            if ($source === 'quark' && strpos($shareLink, 'quark.cn') === false) continue;
            
            // 标准化
            if (strpos($shareLink, 'pan.baidu.com') !== false) $diskType = 'baidu';
            elseif (strpos($shareLink, 'quark.cn') !== false) $diskType = 'quark';
            
            $results[] = [
                'title' => $item['title'] ?? '',
                'url' => $shareLink,
                'disk_type' => $diskType,
                'driveType' => $diskType,
                'source' => '15v5_local'
            ];
        }
    }
}

// 去重
$unique = [];
$seen = [];
foreach ($results as $r) {
    $key = md5($r['url']);
    if (!isset($seen[$key])) {
        $seen[$key] = true;
        $unique[] = $r;
    }
}

echo json_encode([
    'code' => 200,
    'msg' => 'success',
    'data' => $unique,
    'total' => count($unique),
    'source' => 'multi_search'
], JSON_UNESCAPED_UNICODE);