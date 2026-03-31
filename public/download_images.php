<?php
/**
 * 心悦搜索 - 批量下载图片
 * 使用方法：在URL参数中提供图片地址
 * 例如: download_images.php?urls=图片1,图片2,图片3
 */

header('Content-Type: text/html; charset=utf-8');

$host = '127.0.0.1';
$port = '3306';
$dbname = 'xinyue_search';
$username = 'root';
$password = 'Xinyue@2026!db';

// 处理下载请求
if (isset($_GET['urls'])) {
    $urls = explode(',', $_GET['urls']);
    $imgDir = 'D:/phpstudy_pro/WWW/public/static/posters';
    
    echo "<h1>图片下载结果</h1>";
    echo "<pre>";
    
    $success = 0;
    $failed = 0;
    
    foreach ($urls as $index => $url) {
        $url = trim($url);
        if (empty($url)) continue;
        
        $filename = 'poster_' . ($index + 1) . '.jpg';
        $filepath = $imgDir . '/' . $filename;
        
        echo "下载 [$filename]... ";
        
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0');
        
        $data = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($code == 200 && strlen($data) > 1000) {
            file_put_contents($filepath, $data);
            echo "✓ 成功 (" . round(strlen($data)/1024) . " KB)\n";
            $success++;
        } else {
            echo "✗ 失败 (HTTP: $code)\n";
            $failed++;
        }
    }
    
    echo "</pre>";
    echo "<p>成功: $success, 失败: $failed</p>";
    echo "<p><a href='/download_images.php'>继续下载</a></p>";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>批量下载图片</title>
    <style>
        body { font-family: Arial; padding: 20px; max-width: 800px; margin: 0 auto; }
        textarea { width: 100%; height: 200px; margin: 10px 0; }
        button { padding: 10px 20px; background: #667eea; color: #fff; border: none; cursor: pointer; }
        .tips { background: #f5f5f5; padding: 15px; margin: 20px 0; }
    </style>
</head>
<body>
    <h1>批量下载影视图片</h1>
    
    <div class="tips">
        <strong>使用方法：</strong><br>
        1. 在下方输入图片URL（每行一个）<br>
        2. 图片将按顺序保存为 poster_1.jpg 到 poster_25.jpg<br>
        3. 点击"开始下载"按钮
    </div>
    
    <form>
        <textarea name="urls" placeholder="请输入图片URL，每行一个，例如：
https://example.com/image1.jpg
https://example.com/image2.jpg
..."></textarea>
        <br>
        <button type="submit">开始下载</button>
    </form>
    
    <h2>或快速测试</h2>
    <p><a href="/download_images.php?urls=https://picsum.photos/300/400,https://picsum.photos/300/401,https://picsum.photos/300/402">下载3张测试图片</a></p>
</body>
</html>
