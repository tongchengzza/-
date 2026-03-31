<?php
// 直接查看数据库配置
$host = '127.0.0.1';
$port = '3306';
$dbname = 'xinyue_search';
$username = 'root';
$password = 'Xinyue@2026!db';

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h2>当前数据库配置</h2>";
    
    // 查看所有配置
    $stmt = $pdo->query("SELECT conf_key, conf_value, conf_title FROM qf_conf ORDER BY conf_sort DESC, conf_id ASC");
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Key</th><th>Value</th><th>Title</th></tr>";
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['conf_key']) . "</td>";
        echo "<td>" . htmlspecialchars($row['conf_value']) . "</td>";
        echo "<td>" . htmlspecialchars($row['conf_title']) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
} catch (PDOException $e) {
    echo "数据库连接失败: " . $e->getMessage();
}
?>