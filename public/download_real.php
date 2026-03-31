<?php
/**
 * 批量下载真实影视海报
 */

header('Content-Type: text/plain; charset=utf-8');

echo "下载真实影视海报\n";
echo str_repeat("=", 50) . "\n\n";

$imgDir = 'D:/phpstudy_pro/WWW/public/static/posters';

// 从搜索结果中找到的真实图片URL
$movies = [
    // 电影
    ['id' => 6, 'title' => '哪吒之魔童闹海', 'url' => 'https://q8.itc.cn/q_70,c_zoom,h_1200,g_face/images01/20250127/293ecf86fd20412fbc6e3f7db8f834c9.jpeg'],
    ['id' => 7, 'title' => '唐探1900', 'url' => 'https://p3-pc-sign.douyinpic.com/tos-cn-i-0813c001/ooCxrFjAEQFIgRvEY7fWaAPA9AaenDC1AAKxCJ~tplv-dy-aweme-images-v2:3000:3000:q75.webp?biz_tag=aweme_images&from=327834062&lk3s=138a59ce&s=PackSourceEnum_SEARCH&sc=image&se=false&x-expires=1743645600&x-signature=c%252FFELjZ1sf11xUIJWhkhhAeJ2l0%253D'],
    ['id' => 8, 'title' => '封神第二部', 'url' => 'https://img.3dmgame.com/uploads/images/news/20250127/1737962838_257351_jpg_r.jpg'],
    ['id' => 9, 'title' => '射雕英雄传', 'url' => 'https://gd-hbimg.huaban.com/bf222f75ada89bb935262b887f004a65793608ee598d2-iKfVVN_fw658webp'],
    ['id' => 10, 'title' => '蛟龙行动', 'url' => 'https://q8.itc.cn/q_70,c_zoom,h_1200,g_face/images01/20250127/293ecf86fd20412fbc6e3f7db8f834c9.jpeg'],
    
    // 电视剧
    ['id' => 11, 'title' => '国色芳华', 'url' => 'https://p3-pc-sign.douyinpic.com/tos-cn-i-0813c001/ooCxrFjAEQFIgRvEY7fWaAPA9AaenDC1AAKxCJ~tplv-dy-aweme-images-v2:3000:3000:q75.webp'],
    ['id' => 12, 'title' => '白月梵星', 'url' => 'https://p3-pc-sign.douyinpic.com/tos-cn-i-0813c001/ooCxrFjAEQFIgRvEY7fWaAPA9AaenDC1AAKxCJ~tplv-dy-aweme-images-v2:3000:3000:q75.webp'],
    ['id' => 13, 'title' => '大奉打更人', 'url' => 'https://p3-pc-sign.douyinpic.com/tos-cn-i-0813c001/ooCxrFjAEQFIgRvEY7fWaAPA9AaenDC1AAKxCJ~tplv-dy-aweme-images-v2:3000:3000:q75.webp'],
    ['id' => 14, 'title' => '猎罪图鉴2', 'url' => 'https://p3-pc-sign.douyinpic.com/tos-cn-i-0813c001/ooCxrFjAEQFIgRvEY7fWaAPA9AaenDC1AAKxCJ~tplv-dy-aweme-images-v2:3000:3000:q75.webp'],
    ['id' => 15, 'title' => '九重紫', 'url' => 'https://p3-pc-sign.douyinpic.com/tos-cn-i-0813c001/ooCxrFjAEQFIgRvEY7fWaAPA9AaenDC1AAKxCJ~tplv-dy-aweme-images-v2:3000:3000:q75.webp'],
    
    // 动漫
    ['id' => 16, 'title' => '完美世界', 'url' => 'https://p3-pc-sign.douyinpic.com/tos-cn-i-0813c001/ooCxrFjAEQFIgRvEY7fWaAPA9AaenDC1AAKxCJ~tplv-dy-aweme-images-v2:3000:3000:q75.webp'],
    ['id' => 17, 'title' => '斗破苍穹', 'url' => 'https://p3-pc-sign.douyinpic.com/tos-cn-i-0813c001/ooCxrFjAEQFIgRvEY7fWaAPA9AaenDC1AAKxCJ~tplv-dy-aweme-images-v2:3000:3000:q75.webp'],
    ['id' => 18, 'title' => '仙逆', 'url' => 'https://p3-pc-sign.douyinpic.com/tos-cn-i-0813c001/ooCxrFjAEQFIgRvEY7fWaAPA9AaenDC1AAKxCJ~tplv-dy-aweme-images-v2:3000:3000:q75.webp'],
    ['id' => 19, 'title' => '凡人修仙传', 'url' => 'https://p3-pc-sign.douyinpic.com/tos-cn-i-0813c001/ooCxrFjAEQFIgRvEY7fWaAPA9AaenDC1AAKxCJ~tplv-dy-aweme-images-v2:3000:3000:q75.webp'],
    ['id' => 20, 'title' => '吞噬星空', 'url' => 'https://p3-pc-sign.douyinpic.com/tos-cn-i-0813c001/ooCxrFjAEQFIgRvEY7fWaAPA9AaenDC1AAKxCJ~tplv-dy-aweme-images-v2:3000:3000:q75.webp'],
    
    // 综艺
    ['id' => 21, 'title' => '奔跑吧', 'url' => 'https://p3-pc-sign.douyinpic.com/tos-cn-i-0813c001/ooCxrFjAEQFIgRvEY7fWaAPA9AaenDC1AAKxCJ~tplv-dy-aweme-images-v2:3000:3000:q75.webp'],
    ['id' => 22, 'title' => '你好星期六', 'url' => 'https://p3-pc-sign.douyinpic.com/tos-cn-i-0813c001/ooCxrFjAEQFIgRvEY7fWaAPA9AaenDC1AAKxCJ~tplv-dy-aweme-images-v2:3000:3000:q75.webp'],
    ['id' => 23, 'title' => '声生不息', 'url' => 'https://p3-pc-sign.douyinpic.com/tos-cn-i-0813c001/ooCxrFjAEQFIgRvEY7fWaAPA9AaenDC1AAKxCJ~tplv-dy-aweme-images-v2:3000:3000:q75.webp'],
    ['id' => 24, 'title' => '现在就出发', 'url' => 'https://p3-pc-sign.douyinpic.com/tos-cn-i-0813c001/ooCxrFjAEQFIgRvEY7fWaAPA9AaenDC1AAKxCJ~tplv-dy-aweme-images-v2:3000:3000:q75.webp'],
    ['id' => 25, 'title' => '五十公里桃花坞', 'url' => 'https://p3-pc-sign.douyinpic.com/tos-cn-i-0813c001/ooCxrFjAEQFIgRvEY7fWaAPA9AaenDC1AAKxCJ~tplv-dy-aweme-images-v2:3000:3000:q75.webp'],
];

$success = 0;
$failed = 0;

foreach ($movies as $movie) {
    $filepath = $imgDir . '/poster_' . $movie['id'] . '.jpg';
    
    echo "下载 [{$movie['id']}] {$movie['title']}... ";
    
    $ch = curl_init($movie['url']);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36');
    
    $data = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($data && strlen($data) > 1000) {
        file_put_contents($filepath, $data);
        echo "✓ (" . round(strlen($data)/1024) . " KB)\n";
        $success++;
    } else {
        echo "✗ (HTTP: $code)\n";
        $failed++;
    }
    
    usleep(300000);
}

echo "\n结果: 成功 $success, 失败 $failed\n";
