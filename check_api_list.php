<?php
$pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=xinyue_search;charset=utf8mb4', 'root', 'Xinyue@2026!db');

// 检查搜索线路
echo "=== 搜索线路配置 ===\n";
$stmt = $pdo->query('SELECT id, name, type, pantype, status, weight, url FROM qf_api_list');
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
if (empty($rows)) {
    echo "[没有搜索线路]\n";
} else {
    foreach ($rows as $row) {
        echo "ID:{$row['id']} | 名称:{$row['name']} | 类型:{$row['type']} | 网盘:{$row['pantype']} | 状态:{$row['status']} | 权重:{$row['weight']}\n";
        if (!empty($row['url'])) {
            echo "  URL: " . substr($row['url'], 0, 80) . "\n";
        }
    }
}

echo "\n=== 转存功能说明 ===\n";
echo "系统配置 is_quan_zc = 1 表示全网搜索转存已开启\n";
echo "每个线路可以单独设置是否转存（需要在线路配置中设置）\n";
