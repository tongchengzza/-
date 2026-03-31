<?php
/**
 * 调试页面 - 查看实际输出
 */

header('Content-Type: text/html; charset=utf-8');

$host = '127.0.0.1';
$port = '3306';
$dbname = 'xinyue_search';
$username = 'root';
$password = 'Xinyue@2026!db';

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("数据库连接失败: " . $e->getMessage());
}

// 读取缓存
$cacheDir = 'D:/phpstudy_pro/WWW/runtime/api/cache';
$cacheFile = $cacheDir . '/ranking_data_短剧.cache';

if (file_exists($cacheFile)) {
    $data = json_decode(file_get_contents($cacheFile), true);
} else {
    $data = [];
}

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>调试 - 图片显示测试</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .item { display: inline-block; margin: 10px; text-align: center; }
        .item img { width: 150px; height: 200px; border: 1px solid #ccc; }
        .debug { background: #f0f0f0; padding: 10px; margin: 10px 0; }
    </style>
</head>
<body>
    <h1>图片显示调试</h1>
    
    <h2>从缓存读取的数据</h2>
    <div class="debug">
        <pre><?php print_r($data); ?></pre>
    </div>
    
    <h2>图片显示测试</h2>
    <?php foreach ($data as $item): ?>
    <div class="item">
        <img src="<?php echo $item['src']; ?>" alt="<?php echo $item['title']; ?>">
        <p><?php echo $item['title']; ?></p>
        <small><?php echo $item['src']; ?></small>
    </div>
    <?php endforeach; ?>
    
    <h2>直接访问图片测试</h2>
    <p>尝试直接访问第一张图片:</p>
    <img src="/static/images/poster_3ced7282b74a02477fa007b3ed8a99bf.svg" width="150">
    
    <h2>检查文件是否存在</h2>
    <div class="debug">
        <?php
        foreach ($data as $item) {
            $filepath = 'D:/phpstudy_pro/WWW/public' . $item['src'];
            echo $item['src'] . ': ' . (file_exists($filepath) ? '存在' : '不存在') . '<br>';
        }
        ?>
    </div>
</body>
</html>
