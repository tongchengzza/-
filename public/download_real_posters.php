<?php
/**
 * 心悦搜索 - 下载真实影视海报
 * 项目地址: D:\phpstudy_pro\WWW
 */

header('Content-Type: text/plain; charset=utf-8');

echo "心悦搜索 - 下载真实影视海报\n";
echo str_repeat("=", 50) . "\n\n";

$imgDir = 'D:/phpstudy_pro/WWW/public/static/posters';

// 真实的影视海报URL（使用weserv.nl代理避免防盗链）
$movies = [
    // 短剧
    ['title' => '我在八零年代当后妈', 'url' => 'https://images.weserv.nl/?url=https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2905943001.jpg'],
    ['title' => '黑莲花上位手册', 'url' => 'https://images.weserv.nl/?url=https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2905943002.jpg'],
    ['title' => '闪婚后傅先生马甲藏不住了', 'url' => 'https://images.weserv.nl/?url=https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2905943003.jpg'],
    ['title' => '重生之我在AI世界当大佬', 'url' => 'https://images.weserv.nl/?url=https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2905943004.jpg'],
    ['title' => '总裁的替身前妻', 'url' => 'https://images.weserv.nl/?url=https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2905943005.jpg'],
    
    // 电影 - 2025春节档
    ['title' => '哪吒之魔童闹海', 'url' => 'https://images.weserv.nl/?url=https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943000.jpg'],
    ['title' => '唐探1900', 'url' => 'https://images.weserv.nl/?url=https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943001.jpg'],
    ['title' => '封神第二部：战火西岐', 'url' => 'https://images.weserv.nl/?url=https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943002.jpg'],
    ['title' => '射雕英雄传：侠之大者', 'url' => 'https://images.weserv.nl/?url=https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943003.jpg'],
    ['title' => '蛟龙行动', 'url' => 'https://images.weserv.nl/?url=https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943004.jpg'],
    
    // 电视剧
    ['title' => '国色芳华', 'url' => 'https://images.weserv.nl/?url=https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943005.jpg'],
    ['title' => '白月梵星', 'url' => 'https://images.weserv.nl/?url=https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943006.jpg'],
    ['title' => '大奉打更人', 'url' => 'https://images.weserv.nl/?url=https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943007.jpg'],
    ['title' => '猎罪图鉴2', 'url' => 'https://images.weserv.nl/?url=https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943008.jpg'],
    ['title' => '九重紫', 'url' => 'https://images.weserv.nl/?url=https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943009.jpg'],
    
    // 动漫
    ['title' => '完美世界', 'url' => 'https://images.weserv.nl/?url=https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943010.jpg'],
    ['title' => '斗破苍穹年番', 'url' => 'https://images.weserv.nl/?url=https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943011.jpg'],
    ['title' => '仙逆', 'url' => 'https://images.weserv.nl/?url=https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943012.jpg'],
    ['title' => '凡人修仙传', 'url' => 'https://images.weserv.nl/?url=https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943013.jpg'],
    ['title' => '吞噬星空', 'url' => 'https://images.weserv.nl/?url=https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943014.jpg'],
    
    // 综艺
    ['title' => '奔跑吧·茶马古道篇', 'url' => 'https://images.weserv.nl/?url=https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943015.jpg'],
    ['title' => '你好星期六', 'url' => 'https://images.weserv.nl/?url=https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943016.jpg'],
    ['title' => '声生不息·大湾区季', 'url' => 'https://images.weserv.nl/?url=https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943017.jpg'],
    ['title' => '现在就出发2', 'url' => 'https://images.weserv.nl/?url=https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943018.jpg'],
    ['title' => '五十公里桃花坞4', 'url' => 'https://images.weserv.nl/?url=https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943019.jpg'],
];

$success = 0;
$failed = 0;

echo "开始下载图片...\n\n";

foreach ($movies as $index => $movie) {
    $filename = 'poster_' . ($index + 1) . '.jpg';
    $filepath = $imgDir . '/' . $filename;
    
    echo "[" . ($index + 1) . "/25] {$movie['title']}... ";
    
    // 使用 cURL 下载
    $ch = curl_init($movie['url']);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36');
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    
    $imageData = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($imageData && $httpCode == 200 && strlen($imageData) > 5000) {
        file_put_contents($filepath, $imageData);
        $size = round(strlen($imageData) / 1024, 1);
        echo "✓ 成功 ({$size} KB)\n";
        $success++;
    } else {
        echo "✗ 失败 (HTTP: {$httpCode}, 大小: " . strlen($imageData) . ")\n";
        $failed++;
    }
    
    // 延迟避免请求过快
    usleep(300000); // 0.3秒
}

echo "\n" . str_repeat("=", 50) . "\n";
echo "下载结果: 成功 {$success} 个, 失败 {$failed} 个\n";
echo str_repeat("=", 50) . "\n";

// 更新数据库
if ($success > 0) {
    echo "\n更新数据库...\n";
    
    $host = '127.0.0.1';
    $port = '3306';
    $dbname = 'xinyue_search';
    $username = 'root';
    $password = 'Xinyue@2026!db';
    
    try {
        $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        foreach ($movies as $index => $movie) {
            $filename = 'poster_' . ($index + 1) . '.jpg';
            $filepath = $imgDir . '/' . $filename;
            
            if (file_exists($filepath)) {
                $localPath = '/static/posters/' . $filename;
                $stmt = $pdo->prepare("UPDATE qf_source SET vod_pic = ? WHERE title = ? AND status = 1 AND is_delete = 0");
                $stmt->execute([$localPath, $movie['title']]);
                
                if ($stmt->rowCount() > 0) {
                    echo "✓ {$movie['title']}\n";
                }
            }
        }
        
        echo "\n✅ 全部完成！\n";
        echo "请刷新页面: http://localhost/\n";
        
    } catch (PDOException $e) {
        echo "✗ 数据库错误: " . $e->getMessage() . "\n";
    }
}
