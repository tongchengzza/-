<?php
/**
 * 图片访问测试
 */
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>图片测试</title>
</head>
<body>
    <h1>图片访问测试</h1>
    
    <h2>方法1: 直接读取SVG内容</h2>
    <?php
    $svgPath = 'D:/phpstudy_pro/WWW/public/static/images/test.svg';
    if (file_exists($svgPath)) {
        echo '<div style="color:green;">文件存在! 大小: ' . filesize($svgPath) . ' bytes</div>';
        echo '<object data="/static/images/test.svg" type="image/svg+xml" width="100" height="100"></object>';
    } else {
        echo '<div style="color:red;">文件不存在!</div>';
    }
    ?>
    
    <h2>方法2: 使用 base64 编码</h2>
    <?php
    if (file_exists($svgPath)) {
        $content = file_get_contents($svgPath);
        $base64 = base64_encode($content);
        echo '<img src="data:image/svg+xml;base64,' . $base64 . '" width="100" height="100">';
    }
    ?>
    
    <h2>方法3: iframe</h2>
    <iframe src="/static/images/test.svg" width="100" height="100"></iframe>
    
    <h2>方法4: 检查路由问题</h2>
    <p>如果上面图片都不显示，可能是ThinkPHP路由拦截了/static路径。</p>
    <p>请检查 .htaccess 或 web.config 配置。</p>
    
    <h2>检查文件是否存在</h2>
    <?php
    $files = glob('D:/phpstudy_pro/WWW/public/static/images/*');
    foreach ($files as $file) {
        echo basename($file) . ' - ' . filesize($file) . ' bytes<br>';
    }
    ?>
</body>
</html>
