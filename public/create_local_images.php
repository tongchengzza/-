<?php
/**
 * 心悦搜索 - 使用本地占位图片
 * 项目地址: D:\phpstudy_pro\WWW
 */

header('Content-Type: text/plain; charset=utf-8');

echo "心悦搜索 - 创建本地占位图片\n";
echo str_repeat("=", 50) . "\n\n";

// 创建图片目录
$imgDir = 'D:/phpstudy_pro/WWW/public/static/images';
if (!is_dir($imgDir)) {
    mkdir($imgDir, 0777, true);
    echo "✓ 创建图片目录\n";
}

// 创建分类图片
$categories = ['短剧', '电影', '电视剧', '动漫', '综艺'];
$colors = ['FF6B6B', '4ECDC4', '45B7D1', '96CEB4', 'FFEAA7'];

echo "\n【1】创建分类图片\n";
echo str_repeat("-", 40) . "\n";

foreach ($categories as $index => $name) {
    $color = $colors[$index];
    $textColor = $name == '综艺' ? '333333' : 'FFFFFF';
    
    // 使用 placeholder.com 生成图片
    $imageUrl = "https://via.placeholder.com/200x60/$color/$textColor?text=" . urlencode($name);
    
    // 下载图片
    $imageData = file_get_contents($imageUrl);
    if ($imageData) {
        file_put_contents($imgDir . '/category_' . $name . '.png', $imageData);
        echo "✓ $name 图片已创建\n";
    }
}

// 创建资源占位图片
echo "\n【2】创建资源占位图片\n";
echo str_repeat("-", 40) . "\n";

$resources = [
    ['name' => '短剧', 'color' => 'FF6B6B'],
    ['name' => '电影', 'color' => '4ECDC4'],
    ['name' => '电视剧', 'color' => '45B7D1'],
    ['name' => '动漫', 'color' => '96CEB4'],
    ['name' => '综艺', 'color' => 'FFEAA7'],
];

foreach ($resources as $res) {
    $imageUrl = "https://via.placeholder.com/300x400/{$res['color']}/FFFFFF?text=" . urlencode($res['name']);
    $imageData = file_get_contents($imageUrl);
    if ($imageData) {
        file_put_contents($imgDir . '/poster_' . $res['name'] . '.png', $imageData);
        echo "✓ {$res['name']} 海报占位图已创建\n";
    }
}

echo "\n" . str_repeat("=", 50) . "\n";
echo "✅ 本地图片创建完成！\n";
echo str_repeat("=", 50) . "\n";
echo "\n图片保存在: /public/static/images/\n";
echo "请使用这些本地图片链接更新数据库\n";
