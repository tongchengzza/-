<?php
/**
 * 心悦搜索 - 尝试从开放图库获取图片
 */

header('Content-Type: text/plain; charset=utf-8');

echo "尝试从开放图库获取图片\n";
echo str_repeat("=", 50) . "\n\n";

$imgDir = 'D:/phpstudy_pro/WWW/public/static/posters';

// 测试不同图片源
$testUrls = [
    // 腾讯视频封面（可能需要特殊处理）
    'https://puui.qpic.cn/vcover_vt_pic/0/mzc00200f6f0k6k202501221650.jpg/300',
    'https://puui.qpic.cn/vcover_vt_pic/0/rt2q6k6y6y6y6y6202501181050.jpg/300',
    'https://puui.qpic.cn/vcover_vt_pic/0/mzc00200xyzabcde20250115.jpg/300',
];

echo "测试图片源...\n\n";

foreach ($testUrls as $index => $url) {
    echo "[$index] $url\n";
    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36');
    
    $data = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($code == 200 && strlen($data) > 1000) {
        $file = $imgDir . '/test_' . $index . '.jpg';
        file_put_contents($file, $data);
        echo "  ✓ 成功! 大小: " . strlen($data) . " bytes\n";
    } else {
        echo "  ✗ 失败 (HTTP: $code, 大小: " . strlen($data) . ")\n";
    }
}

echo "\n" . str_repeat("=", 50) . "\n";

// 尝试其他方法
echo "\n尝试其他图片源...\n\n";

// 优酷
$urls = [
    'https://pic3.iqiyipic.com/image/20250115/vb_100_20250115.jpg',
    'https://pic0.iqiyipic.com/image/20250115/vb_100_20250115.jpg',
];

foreach ($urls as $url) {
    echo "测试: " . substr($url, 0, 60) . "... ";
    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    
    $data = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($code == 200 && strlen($data) > 500) {
        echo "✓ 成功\n";
    } else {
        echo "✗ 失败\n";
    }
}

echo "\n" . str_repeat("=", 50) . "\n";
echo "多数影视网站有保护机制\n";
echo "建议方案：\n";
echo "1. 手动下载图片\n";
echo "2. 告诉我图片URL，我帮你批量更新\n";
