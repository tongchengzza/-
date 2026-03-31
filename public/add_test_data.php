<?php
// 直接使用PDO测试中文插入
$pdo = new PDO('mysql:host=127.0.0.1;dbname=xinyue_search;charset=utf8mb4', 'root', 'root');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

try {
    $stmt = $pdo->prepare("INSERT INTO qf_source (title, url, my_url, is_type, status, is_delete, is_time, create_time, update_time) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $title = '逐玉(2026)【40集全】';
    $url = 'https://pan.quark.cn/s/13d80605f6ca';
    $myUrl = '';
    $isType = 0;
    $status = 1;
    $isDelete = 0;
    $isTime = 1;
    $now = time();

    $stmt->bindParam(1, $title);
    $stmt->bindParam(2, $url);
    $stmt->bindParam(3, $myUrl);
    $stmt->bindParam(4, $isType);
    $stmt->bindParam(5, $status);
    $stmt->bindParam(6, $isDelete);
    $stmt->bindParam(7, $isTime);
    $stmt->bindParam(8, $now);
    $stmt->bindParam(9, $now);

    $result = $stmt->execute();
    echo "Insert result: " . ($result ? 'OK' : 'FAIL') . "\n";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

// 查询验证
$stmt2 = $pdo->query("SELECT source_id, title FROM qf_source");
$rows = $stmt2->fetchAll(PDO::FETCH_ASSOC);
echo "Count: " . count($rows) . "\n";
foreach ($rows as $row) {
    echo "ID: {$row['source_id']}, Title: {$row['title']}\n";
}