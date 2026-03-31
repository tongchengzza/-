<?php
$pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=xinyue_search;charset=utf8mb4', 'root', 'Xinyue@2026!db');

// 查看表结构
echo "=== qf_api_list 表结构 ===\n";
$stmt = $pdo->query('DESCRIBE qf_api_list');
$cols = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($cols as $col) {
    echo "{$col['Field']} - {$col['Type']} ({$col['Null']})\n";
}

// 直接插入
echo "\n=== 插入15v5线路 ===\n";
$sql = "INSERT INTO qf_api_list (name, type, pantype, status, weight, url) VALUES ('15v5短剧搜索', 'api', 0, 1, 100, 'https://www.15v5.com/api/frontend/search?q={keyword}&theme=btlm-V96&limit=200')";
try {
    $pdo->exec($sql);
    echo "插入成功！新ID: " . $pdo->lastInsertId() . "\n";
} catch (Exception $e) {
    echo "插入失败: " . $e->getMessage() . "\n";
}

// 查看结果
echo "\n=== 当前线路 ===\n";
$stmt = $pdo->query('SELECT id, name, type, pantype, status, weight, url FROM qf_api_list');
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "ID:{$row['id']} | {$row['name']} | {$row['type']} | {$row['pantype']} | {$row['weight']}\n";
    echo "   URL: {$row['url']}\n";
}
