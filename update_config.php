<?php
// 更新数据库配置
$host = '127.0.0.1';
$port = '3306';
$dbname = 'xinyue_search';
$username = 'root';
$password = 'Xinyue@2026!db';

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h2>更新配置</h2>";
    
    // 需要更新的配置
    $updates = [
        'app_name' => '广泛影视',
        'app_subname' => '更多好片闲鱼搜索：广泛影视',
    ];
    
    foreach ($updates as $key => $value) {
        $stmt = $pdo->prepare("UPDATE qf_conf SET conf_value = ? WHERE conf_key = ?");
        $stmt->execute([$value, $key]);
        
        $affected = $stmt->rowCount();
        if ($affected > 0) {
            echo "<p>✓ 已更新: $key = $value</p>";
        } else {
            // 如果配置不存在，插入新配置
            $stmt = $pdo->prepare("INSERT INTO qf_conf (conf_key, conf_value, conf_title, conf_status, conf_sort) VALUES (?, ?, ?, 1, 100)");
            $title = $key == 'app_name' ? '网站名称' : '网站副标题';
            $stmt->execute([$key, $value, $title]);
            echo "<p>✓ 已插入: $key = $value</p>";
        }
    }
    
    echo "<h3>更新后的配置：</h3>";
    
    // 查看更新后的配置
    $stmt = $pdo->query("SELECT conf_key, conf_value, conf_title FROM qf_conf WHERE conf_key IN ('app_name', 'app_subname') ORDER BY conf_id ASC");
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
    
    echo "<p><strong>配置更新完成！请刷新网站首页查看效果。</strong></p>";
    
} catch (PDOException $e) {
    echo "数据库连接失败: " . $e->getMessage();
}
?>