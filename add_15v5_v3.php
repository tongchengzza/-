<?php
$pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=xinyue_search;charset=utf8mb4', 'root', 'Xinyue@2026!db');

// 15v5 API 返回字段映射
// 15v5字段 -> 系统字段
$field_map = json_encode([
    'title' => 'title',        // 标题
    'shareLink' => 'url',     // 链接
    'driveType' => 'is_type', // 网盘类型 (quark=0, baidu=2)
    'checkStatus' => 'status'  // 状态
], JSON_UNESCAPED_UNICODE);

// 更新 ID 5 的 field_map
$sql = "UPDATE qf_api_list SET field_map = ? WHERE id = 5";
$stmt = $pdo->prepare($sql);
$stmt->execute([$field_map]);

echo "✅ 字段映射已更新\n";

// 验证
$stmt = $pdo->query('SELECT id, name, field_map FROM qf_api_list WHERE id = 5');
$row = $stmt->fetch(PDO::FETCH_ASSOC);
echo "\nID: {$row['id']}\n";
echo "名称: {$row['name']}\n";
echo "字段映射: {$row['field_map']}\n";
