<?php
// 命令行更新数据库配置
$host = '127.0.0.1';
$port = '3306';
$dbname = 'xinyue_search';
$username = 'root';
$password = 'Xinyue@2026!db';

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "=== 更新广泛影视配置 ===\n\n";
    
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
            echo "✓ 已更新: $key = $value\n";
        } else {
            // 如果配置不存在，插入新配置
            $stmt = $pdo->prepare("INSERT INTO qf_conf (conf_key, conf_value, conf_title, conf_status, conf_sort) VALUES (?, ?, ?, 1, 100)");
            $title = $key == 'app_name' ? '网站名称' : '网站副标题';
            $stmt->execute([$key, $value, $title]);
            echo "✓ 已插入: $key = $value\n";
        }
    }
    
    echo "\n=== 更新后的配置 ===\n";
    
    // 查看更新后的配置
    $stmt = $pdo->query("SELECT conf_key, conf_value, conf_title FROM qf_conf WHERE conf_key IN ('app_name', 'app_subname') ORDER BY conf_id ASC");
    echo "+------------------+---------------------------------------+------------------+\n";
    echo "| Key              | Value                                 | Title            |\n";
    echo "+------------------+---------------------------------------+------------------+\n";
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        printf("| %-16s | %-37s | %-16s |\n", 
            $row['conf_key'], 
            $row['conf_value'], 
            $row['conf_title']);
    }
    echo "+------------------+---------------------------------------+------------------+\n";
    
    echo "\n✓ 配置更新完成！请访问网站首页查看效果。\n";
    
} catch (PDOException $e) {
    echo "数据库连接失败: " . $e->getMessage() . "\n";
}
?>