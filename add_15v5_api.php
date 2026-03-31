<?php
$pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=xinyue_search;charset=utf8mb4', 'root', 'Xinyue@2026!db');

// 15v5 API 配置
$api_url = 'https://www.15v5.com/api/frontend/search?q={keyword}&theme=btlm-V96&limit=200';

// 插入 15v5 搜索线路
$sql = "INSERT INTO qf_api_list (name, type, pantype, status, weight, url, extra) VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmt = $pdo->prepare($sql);

// name, type (api/tg/html/kk), pantype (0=夸克,2=百度,3=UC,4=迅雷), status, weight, url, extra
$stmt->execute([
    '15v5短剧搜索',      // 名称
    'api',              // 类型
    0,                  // 夸克网盘
    1,                  // 启用
    100,                // 权重（高优先级）
    $api_url,           // API URL
    ''                  // extra字段
]);

echo "✅ 15v5 搜索线路已添加！\n";
echo "线路ID: " . $pdo->lastInsertId() . "\n\n";

// 验证添加成功
$stmt = $pdo->query('SELECT id, name, type, pantype, status, weight, url FROM qf_api_list ORDER BY id DESC LIMIT 3');
echo "当前搜索线路:\n";
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "- ID:{$row['id']} | {$row['name']} | 类型:{$row['type']} | 网盘:{$row['pantype']} | 权重:{$row['weight']}\n";
}
