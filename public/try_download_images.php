<?php
/**
 * 心悦搜索 - 尝试从公开API获取影视图片
 */

header('Content-Type: text/plain; charset=utf-8');

echo "尝试获取公开影视图片\n";
echo str_repeat("=", 50) . "\n\n";

$imgDir = 'D:/phpstudy_pro/WWW/public/static/posters';

// TMDB API (免费的影视数据库)
$tmdbApiKey = ''; // 需要自行申请

// 使用公开的图片源
// 这里使用 placeholder 图片服务，带文字

echo "方案1: 使用精美的占位图（带影视名称）\n";
echo "方案2: 尝试访问其他图片源\n\n";

// 创建一个图片下载器
function downloadImage($url, $filepath) {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36');
    $data = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($code == 200 && strlen($data) > 1000) {
        file_put_contents($filepath, $data);
        return true;
    }
    return false;
}

// 尝试从不同源获取图片
$testUrls = [
    'https://picsum.photos/300/400', // 随机图片
    'https://via.placeholder.com/300x400.png', 
];

echo "测试图片源...\n\n";

foreach ($testUrls as $url) {
    echo "测试: $url ... ";
    $testFile = $imgDir . '/test_download.jpg';
    if (downloadImage($url, $testFile)) {
        echo "成功! (大小: " . filesize($testFile) . " bytes)\n";
    } else {
        echo "失败\n";
    }
}

echo "\n" . str_repeat("=", 50) . "\n";
echo "由于多数影视图片网站有保护机制，建议：\n";
echo "1. 手动从豆瓣/腾讯下载图片\n";
echo "2. 把图片放到: D:\\phpstudy_pro\\WWW\\public\\static\\posters\\\n";
echo "3. 文件命名: poster_1.jpg, poster_2.jpg ... poster_25.jpg\n";
echo "\n或者你可以告诉我具体的图片URL，我帮你批量更新到数据库\n";
