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
    
    echo "<h2>更新广泛影视配置</h2>";
    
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
            echo "<p style='color:green'>✓ 已更新: $key = $value</p>";
        } else {
            // 如果配置不存在，插入新配置
            $stmt = $pdo->prepare("INSERT INTO qf_conf (conf_key, conf_value, conf_title, conf_status, conf_sort) VALUES (?, ?, ?, 1, 100)");
            $title = $key == 'app_name' ? '网站名称' : '网站副标题';
            $stmt->execute([$key, $value, $title]);
            echo "<p style='color:blue'>✓ 已插入: $key = $value</p>";
        }
    }
    
    echo "<h3>更新后的配置：</h3>";
    
    // 查看更新后的配置
    $stmt = $pdo->query("SELECT conf_key, conf_value, conf_title FROM qf_conf WHERE conf_key IN ('app_name', 'app_subname') ORDER BY conf_id ASC");
    echo "<table border='1' cellpadding='5' style='border-collapse:collapse;'>";
    echo "<tr><th>Key</th><th>Value</th><th>Title</th></tr>";
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "<tr>";
        echo "<td style='padding:5px;'>" . htmlspecialchars($row['conf_key']) . "</td>";
        echo "<td style='padding:5px;'>" . htmlspecialchars($row['conf_value']) . "</td>";
        echo "<td style='padding:5px;'>" . htmlspecialchars($row['conf_title']) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<p style='color:green;font-weight:bold;margin-top:20px;'>配置更新完成！请访问 <a href='/'>网站首页</a> 查看效果。</p>";
    
    // 显示当前首页预览
    echo "<hr><h3>首页预览：</h3>";
    echo "<div style='background:#f5f5f5;padding:20px;border-radius:10px;'>";
    echo "<div style='background:linear-gradient(135deg, #667eea 0%, #764ba2 100%);padding:40px 20px;text-align:center;color:#fff;border-radius:10px 10px 0 0;'>";
    
    // 获取更新后的配置
    $stmt = $pdo->query("SELECT conf_key, conf_value FROM qf_conf WHERE conf_key IN ('app_name', 'app_subname')");
    $config = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $config[$row['conf_key']] = $row['conf_value'];
    }
    
    echo "<h1 style='font-size:32px;margin-bottom:10px;'>" . ($config['app_name'] ?? '广泛影视') . "</h1>";
    echo "<p style='font-size:16px;opacity:0.9;'>" . ($config['app_subname'] ?? '更多好片闲鱼搜索：广泛影视') . "</p>";
    echo "</div>";
    echo "</div>";
    
} catch (PDOException $e) {
    echo "<p style='color:red'>数据库连接失败: " . $e->getMessage() . "</p>";
}
?>