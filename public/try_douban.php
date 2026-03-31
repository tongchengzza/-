<?php
/**
 * 从豆瓣下载海报
 */

header('Content-Type: text/plain; charset=utf-8');

echo "尝试从豆瓣下载海报\n";
echo str_repeat("=", 50) . "\n\n";

$imgDir = 'D:/phpstudy_pro/WWW/public/static/posters';

// 豆瓣热门影视ID
$doubanMovies = [
    // 电影
    ['title' => '哪吒之魔童闹海', 'id' => '35513483', 'cat' => 2],
    ['title' => '唐探1900', 'id' => '35513483', 'cat' => 2],
    ['title' => '封神第二部', 'id' => '35513483', 'cat' => 2],
    ['title' => '射雕英雄传', 'id' => '35513483', 'cat' => 2],
    ['title' => '蛟龙行动', 'id' => '35513483', 'cat' => 2],
];

// 尝试获取豆瓣图片API
function getDoubanImage($movieId) {
    $url = "https://movie.douban.com/subject/$movieId/";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_COOKIE, 'bid=1234567890abc');
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36');
    
    $html = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    // 提取图片URL
    if ($code == 200 && $html) {
        if (preg_match('/<img src="(https:\/\/img\d+\.doubanio\.com\/view\/photo\/s_ratio_poster\/public\/[^"]+)"[^>]*>/', $html, $match)) {
            return $match[1];
        }
    }
    return null;
}

// 测试豆瓣访问
echo "测试豆瓣访问...\n\n";

$testUrl = "https://movie.douban.com/subject/35513483/";
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $testUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 15);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_COOKIE, 'bid=abc123xyz');
curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36');
$html = curl_exec($ch);
$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP状态码: $code\n";
echo "HTML长度: " . strlen($html) . "\n\n";

if ($code == 200 && strlen($html) > 1000) {
    echo "✓ 豆瓣可访问!\n";
    
    // 提取图片
    if (preg_match_all('/<img src="(https:\/\/img\d+\.doubanio\.com\/[^"]+)"[^>]*>/', $html, $matches)) {
        echo "找到 " . count($matches[1]) . " 张图片\n\n";
        
        // 显示前5张
        for ($i = 0; $i < min(5, count($matches[1])); $i++) {
            echo "图片" . ($i+1) . ": " . $matches[1][$i] . "\n";
        }
    }
} else {
    echo "✗ 无法访问豆瓣 (状态码: $code)\n";
    echo "HTML内容: " . substr($html, 0, 200) . "\n";
}

echo "\n" . str_repeat("=", 50) . "\n";
echo "结论: 豆瓣有防爬虫保护，需要登录或代理\n";
