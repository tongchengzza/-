<?php
/**
 * 只显示用户转存的资源搜索
 * 只返回 is_user=1 的资源，显示用户自己的分享链接
 */

header('Content-Type: application/json; charset=utf-8');

$pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=xinyue_search;charset=utf8mb4', 'root', 'Xinyue@2026!db');

// 获取搜索词
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// 如果有搜索词，模糊匹配标题
if (!empty($search)) {
    $stmt = $pdo->prepare("
        SELECT source_id, title, url, code, my_url, my_code, is_type
        FROM qf_source 
        WHERE is_user = 1 AND is_delete = 0 AND title LIKE ?
        ORDER BY update_time DESC
        LIMIT 50
    ");
    $stmt->execute(['%' . $search . '%']);
} else {
    // 无搜索词则返回最近的转存资源
    $stmt = $pdo->query("
        SELECT source_id, title, url, code, my_url, my_code, is_type
        FROM qf_source 
        WHERE is_user = 1 AND is_delete = 0
        ORDER BY update_time DESC
        LIMIT 50
    ");
}

$results = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    // 网盘类型映射
    $diskTypes = ['quark', 'alipan', 'baidu', 'uc', 'thunder'];
    $diskNames = ['夸克网盘', '阿里云盘', '百度网盘', 'UC网盘', '迅雷网盘'];
    $isType = intval($row['is_type']);
    
    $results[] = [
        'source_id' => $row['source_id'],
        'title' => $row['title'],
        'url' => $row['my_url'],  // 返回用户自己的分享链接
        'code' => $row['my_code'],  // 返回用户自己的提取码
        'disk_type' => $diskTypes[$isType] ?? 'baidu',
        'disk_name' => $diskNames[$isType] ?? '百度网盘',
        'original_url' => $row['url'],  // 保留原始链接供参考
    ];
}

$response = [
    'list_path' => $results,
    'meta' => [
        'search_term' => $search,
        'total_results' => count($results),
        'mode' => 'user_only',  // 标记为只显示用户转存的资源
        'timestamp' => date('Y-m-d H:i:s')
    ]
];

echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
?>