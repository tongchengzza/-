<?php
// 验证更改是否生效
$host = '127.0.0.1';
$port = '3306';
$dbname = 'xinyue_search';
$username = 'root';
$password = 'Xinyue@2026!db';

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "=== 验证更改 ===\n\n";
    
    // 检查数据库配置
    echo "1. 数据库配置检查:\n";
    $stmt = $pdo->query("SELECT conf_key, conf_value FROM qf_conf WHERE conf_key IN ('app_name', 'app_subname')");
    $configOk = true;
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "   {$row['conf_key']}: {$row['conf_value']}\n";
        
        if ($row['conf_key'] == 'app_name' && $row['conf_value'] != '广泛影视') {
            $configOk = false;
        }
        if ($row['conf_key'] == 'app_subname' && $row['conf_value'] != '更多好片闲鱼搜索：广泛影视') {
            $configOk = false;
        }
    }
    
    if ($configOk) {
        echo "   ✓ 数据库配置正确\n";
    } else {
        echo "   ✗ 数据库配置有误\n";
    }
    
    // 检查关键文件
    echo "\n2. 关键文件检查:\n";
    
    $filesToCheck = [
        'public/index_image.php' => ['广泛影视', '更多好片闲鱼搜索：广泛影视'],
        'public/index_new.php' => ['广泛影视', '更多好片闲鱼搜索：广泛影视'],
        'public/simple.php' => ['广泛影视 - 图片版', '广泛影视'],
    ];
    
    $filesOk = true;
    foreach ($filesToCheck as $file => $patterns) {
        $path = __DIR__ . DIRECTORY_SEPARATOR . $file;
        if (file_exists($path)) {
            $content = file_get_contents($path);
            $allFound = true;
            foreach ($patterns as $pattern) {
                if (strpos($content, $pattern) === false) {
                    $allFound = false;
                    break;
                }
            }
            
            if ($allFound) {
                echo "   ✓ $file: 包含正确文本\n";
            } else {
                echo "   ✗ $file: 文本不匹配\n";
                $filesOk = false;
            }
        } else {
            echo "   ✗ $file: 文件不存在\n";
            $filesOk = false;
        }
    }
    
    // 检查是否还有"心悦搜索"
    echo "\n3. 检查是否还有'心悦搜索':\n";
    $searchFile = __DIR__ . DIRECTORY_SEPARATOR . 'search_xinyue.php';
    if (file_exists($searchFile)) {
        include $searchFile;
    } else {
        echo "   搜索脚本不存在\n";
    }
    
    echo "\n=== 总结 ===\n";
    if ($configOk && $filesOk) {
        echo "✓ 所有更改已成功应用！\n";
        echo "✓ 网站名称已从'心悦搜索'改为'广泛影视'\n";
        echo "✓ 网站副标题已改为'更多好片闲鱼搜索：广泛影视'\n";
        echo "✓ 请访问 http://localhost/ 查看效果\n";
    } else {
        echo "✗ 部分更改未完成，请检查上述问题\n";
    }
    
} catch (PDOException $e) {
    echo "数据库连接失败: " . $e->getMessage() . "\n";
}
?>