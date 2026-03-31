<?php
$pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=xinyue_search;charset=utf8mb4', 'root', 'Xinyue@2026!db');

// 检查搜索线路
echo "=== 搜索线路配置 ===\n";
$stmt = $pdo->query('SELECT id, name, type, pantype, status, weight, url, IF(is_zc=1,"是","否") as is_zc FROM qf_api_list LIMIT 20');
echo "ID | 名称 | 类型 | 网盘类型 | 状态 | 权重 | 转存\n";
echo "---\n";
foreach ($stmt as $row) {
    echo $row['id'] . ' | ' . $row['name'] . ' | ' . $row['type'] . ' | ' . $row['pantype'] . ' | ' . $row['status'] . ' | ' . $row['weight'] . ' | ' . $row['is_zc'] . "\n";
}

echo "\n=== 转存开关说明 ===\n";
echo "is_quan_zc = 1 表示开启全网转存\n";
echo "is_quan_type = 0 表示转存模式\n";
