<?php
// 清理重复配置
$host = '127.0.0.1';
$port = '3306';
$dbname = 'xinyue_search';
$username = 'root';
$password = 'Xinyue@2026!db';

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "=== 清理重复配置 ===\n\n";
    
    // 查找重复的app_name配置
    $stmt = $pdo->query("SELECT conf_key, COUNT(*) as count FROM qf_conf WHERE conf_key = 'app_name' GROUP BY conf_key HAVING count > 1");
    $duplicates = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($duplicates) > 0) {
        echo "发现重复的app_name配置，正在清理...\n";
        
        // 保留最新的一个，删除旧的
        $stmt = $pdo->query("SELECT conf_id FROM qf_conf WHERE conf_key = 'app_name' ORDER BY conf_id DESC");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if (count($rows) > 1) {
            // 保留最新的（ID最大的）
            $keepId = $rows[0]['conf_id'];
            
            // 删除其他的
            $stmt = $pdo->prepare("DELETE FROM qf_conf WHERE conf_key = 'app_name' AND conf_id != ?");
            $stmt->execute([$keepId]);
            $deleted = $stmt->rowCount();
            
            echo "✓ 已删除 $deleted 条重复的app_name配置，保留ID: $keepId\n";
        }
    } else {
        echo "没有发现重复配置。\n";
    }
    
    echo "\n=== 当前配置 ===\n";
    
    // 查看当前配置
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
    
    echo "\n✓ 配置清理完成！\n";
    
} catch (PDOException $e) {
    echo "数据库连接失败: " . $e->getMessage() . "\n";
}
?>