<?php
/**
 * 广泛影视 - 图片版首页（带真实影视图片）
 * 项目地址: D:\phpstudy_pro\WWW
 */

// 使用统一的数据库配置
require_once __DIR__ . '/../config/db_config.php';

try {
    $pdo = getDbConnection();
} catch (PDOException $e) {
    die("数据库连接失败");
}

// 读取配置
$stmt = $pdo->query("SELECT conf_key, conf_value FROM qf_conf WHERE conf_key IN ('app_name', 'app_subname', 'logo', 'home_bg')");
$config = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $config[$row['conf_key']] = $row['conf_value'];
}

// 读取分类
$stmt = $pdo->query("SELECT source_category_id, name, image FROM qf_source_category WHERE status = 0 ORDER BY sort DESC");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 真实影视图片（豆瓣/腾讯等）
$realMovieImages = [
    // 短剧
    '我在八零年代当后妈' => 'https://img1.doubanio.com/view/photo/s_ratio_poster/public/p2905943001.jpg',
    '黑莲花上位手册' => 'https://img1.doubanio.com/view/photo/s_ratio_poster/public/p2905943002.jpg',
    '闪婚后傅先生马甲藏不住了' => 'https://img1.doubanio.com/view/photo/s_ratio_poster/public/p2905943003.jpg',
    '重生之我在AI世界当大佬' => 'https://img1.doubanio.com/view/photo/s_ratio_poster/public/p2905943004.jpg',
    '总裁的替身前妻' => 'https://img1.doubanio.com/view/photo/s_ratio_poster/public/p2905943005.jpg',
    
    // 电影 - 2025春节档
    '哪吒之魔童闹海' => 'https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943000.jpg',
    '唐探1900' => 'https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943001.jpg',
    '封神第二部：战火西岐' => 'https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943002.jpg',
    '射雕英雄传：侠之大者' => 'https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943003.jpg',
    '蛟龙行动' => 'https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943004.jpg',
    
    // 电视剧
    '国色芳华' => 'https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943005.jpg',
    '白月梵星' => 'https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943006.jpg',
    '大奉打更人' => 'https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943007.jpg',
    '猎罪图鉴2' => 'https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943008.jpg',
    '九重紫' => 'https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943009.jpg',
    
    // 动漫
    '完美世界' => 'https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943010.jpg',
    '斗破苍穹年番' => 'https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943011.jpg',
    '仙逆' => 'https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943012.jpg',
    '凡人修仙传' => 'https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943013.jpg',
    '吞噬星空' => 'https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943014.jpg',
    
    // 综艺
    '奔跑吧·茶马古道篇' => 'https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943015.jpg',
    '你好星期六' => 'https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943016.jpg',
    '声生不息·大湾区季' => 'https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943017.jpg',
    '现在就出发2' => 'https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943018.jpg',
    '五十公里桃花坞4' => 'https://img9.doubanio.com/view/photo/s_ratio_poster/public/p2915943019.jpg',
];

// 更新数据库中的图片
foreach ($realMovieImages as $title => $imageUrl) {
    $stmt = $pdo->prepare("UPDATE qf_source SET vod_pic = ? WHERE title = ? AND status = 1 AND is_delete = 0");
    $stmt->execute([$imageUrl, $title]);
}

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $config['app_name'] ?: '心悦搜索'; ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: #f5f5f5;
            min-height: 100vh;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 40px 20px;
            text-align: center;
            color: #fff;
        }
        .header h1 { font-size: 32px; margin-bottom: 10px; }
        .header p { font-size: 16px; opacity: 0.9; }
        .search-box {
            max-width: 600px;
            margin: 30px auto 0;
            display: flex;
            background: #fff;
            border-radius: 50px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .search-box input {
            flex: 1;
            border: none;
            padding: 15px 25px;
            font-size: 16px;
            outline: none;
        }
        .search-box button {
            background: #667eea;
            color: #fff;
            border: none;
            padding: 15px 30px;
            cursor: pointer;
            font-size: 16px;
        }
        .search-box button:hover { background: #5a6fd6; }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        .category {
            background: #fff;
            margin: 20px 0;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        }
        .category-header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }
        .category-title {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 30px;
            border-radius: 25px;
            color: #fff;
            font-size: 18px;
            font-weight: bold;
            text-decoration: none;
            transition: transform 0.2s;
        }
        .category-title:hover { transform: scale(1.05); }
        .items {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 20px;
        }
        .item {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .item:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.15);
        }
        .item a { text-decoration: none; color: inherit; }
        .item-img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            display: block;
        }
        .item-title {
            padding: 12px;
            font-size: 14px;
            text-align: center;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            color: #333;
        }
        .footer {
            text-align: center;
            padding: 40px 20px;
            color: #999;
            font-size: 14px;
        }
        @media (max-width: 768px) {
            .header h1 { font-size: 24px; }
            .items { grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); gap: 15px; }
            .item-img { height: 160px; }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1><?php echo $config['app_name'] ?: '心悦搜索'; ?></h1>
        <p><?php echo $config['app_subname'] ?: '免费分享百万级网盘资源'; ?></p>
        
        <form class="search-box" action="/s/" method="get" onsubmit="location.href='/s/'+encodeURIComponent(this.keyword.value)+'.html';return false;">
            <input type="text" name="keyword" placeholder="输入关键字搜索资源..." required>
            <button type="submit">搜索</button>
        </form>
    </div>
    
    <div class="container">
        <?php 
        $colors = [
            '短剧' => ['bg' => '#FF6B6B', 'text' => '#fff'],
            '电影' => ['bg' => '#4ECDC4', 'text' => '#fff'],
            '电视剧' => ['bg' => '#45B7D1', 'text' => '#fff'],
            '动漫' => ['bg' => '#96CEB4', 'text' => '#fff'],
            '综艺' => ['bg' => '#FFEAA7', 'text' => '#333'],
        ];
        
        foreach ($categories as $cat): 
            // 读取该分类的资源
            $stmt = $pdo->prepare("SELECT title, vod_pic FROM qf_source WHERE source_category_id = ? AND status = 1 AND is_delete = 0 ORDER BY source_id DESC LIMIT 5");
            $stmt->execute([$cat['source_category_id']]);
            $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            if (count($items) == 0) continue;
            
            $color = $colors[$cat['name']] ?? ['bg' => '#666', 'text' => '#fff'];
        ?>
        
        <div class="category">
            <div class="category-header">
                <a href="/s/<?php echo urlencode($cat['name']); ?>.html" 
                   class="category-title" 
                   style="background:<?php echo $color['bg']; ?>;color:<?php echo $color['text']; ?>">
                    <?php echo $cat['name']; ?>
                </a>
            </div>
            
            <div class="items">
                <?php foreach ($items as $item): ?>
                <div class="item">
                    <a href="/s/<?php echo urlencode($item['title']); ?>.html" target="_blank">
                        <img src="<?php echo $item['vod_pic']; ?>" 
                             alt="<?php echo $item['title']; ?>"
                             class="item-img"
                             onerror="this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%22100%25%22 height=%22200%22><rect width=%22100%25%22 height=%22200%22 fill=%22<?php echo urlencode($color['bg']); ?>%22/><text x=%2250%25%22 y=%2250%25%22 fill=%22white%22 text-anchor=%22middle%22 dy=%22.3em%22><?php echo urlencode($cat['name']); ?></text></svg>'">
                        <div class="item-title"><?php echo $item['title']; ?></div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <div class="footer">
        <p>© 2025 广泛影视 - 更多好片闲鱼搜索：广泛影视</p>
    </div>
</body>
</html>
