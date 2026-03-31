<?php
// 测试 API 返回
$pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=xinyue_search;charset=utf8mb4', 'root', 'Xinyue@2026!db');

$title = '后妈';

$stmt = $pdo->prepare("SELECT source_id, title, my_url, my_code, is_type FROM qf_source WHERE is_user=1 AND is_delete=0 AND title LIKE ? LIMIT 50");
$stmt->execute(['%' . $title . '%']);

$diskTypes = ['quark', 'alipan', 'baidu', 'uc', 'thunder'];
$diskNames = ['夸克网盘', '阿里云盘', '百度网盘', 'UC网盘', '迅雷网盘'];

$list = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $isType = intval($row['is_type']);
    $list[] = [
        'title' => $row['title'],
        'url' => $row['my_url'],
        'disk_type' => $diskTypes[$isType] ?? 'baidu',
        'disk_name' => $diskNames[$isType] ?? '百度网盘',
        'code' => $row['my_code']
    ];
}

echo json_encode(['code' => 200, 'data' => $list], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
?>