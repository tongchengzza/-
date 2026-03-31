<?php
/**
 * 简单的全网搜索接口 - 直接调用 add.php
 */

header('Content-Type: application/json; charset=utf-8');

$title = $_GET['title'] ?? $_POST['title'] ?? '';

if (empty($title)) {
    echo json_encode(['code' => 200, 'message' => '临时资源获取成功', 'data' => []]);
    exit;
}

// 直接调用 add.php
$url = 'http://127.0.0.1/add.php?search=' . urlencode($title);
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);

if ($data && isset($data['list_path']) && is_array($data['list_path'])) {
    $results = [];
    foreach ($data['list_path'] as $item) {
        $results[] = [
            'title' => $item['title'] ?? '',
            'url' => $item['url'] ?? '',
            'disk_type' => $item['disk_type'] ?? '',
            'disk_name' => $item['disk_name'] ?? '',
            'code' => $item['code'] ?? ''
        ];
    }
    echo json_encode(['code' => 200, 'message' => '临时资源获取成功', 'data' => $results]);
} else {
    echo json_encode(['code' => 200, 'message' => '临时资源获取成功', 'data' => []]);
}
