<?php
/**
 * 简化版前台 - 直接显示图片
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
    die("数据库连接失败");
}

// 读取分类
$stmt = $pdo->query("SELECT source_category_id, name, image FROM qf_source_category WHERE status = 0 ORDER BY sort DESC");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>广泛影视 - 图片版</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
        .category { background: #fff; margin: 20px 0; padding: 20px; border-radius: 8px; }
        .category-title { 
            display: inline-block; 
            padding: 10px 30px; 
            border-radius: 8px; 
            color: #fff; 
            font-size: 20px; 
            font-weight: bold;
            text-decoration: none;
            margin-bottom: 15px;
        }
        .items { display: flex; flex-wrap: wrap; gap: 15px; }
        .item { 
            width: 150px; 
            text-align: center; 
            background: #fff; 
            border-radius: 8px; 
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .item img { width: 150px; height: 200px; object-fit: cover; }
        .item p { 
            margin: 0; 
            padding: 10px; 
            font-size: 14px; 
            white-space: nowrap; 
            overflow: hidden; 
            text-overflow: ellipsis;
        }
        .item a { text-decoration: none; color: #333; }
    </style>
</head>
<body>
    <h1 style="text-align:center;">广泛影视</h1>
    
    <?php foreach ($categories as $cat): ?>
    <?php
    // 读取该分类的资源
    $stmt = $pdo->prepare("SELECT title, vod_pic FROM qf_source WHERE source_category_id = ? AND status = 1 AND is_delete = 0 ORDER BY source_id DESC LIMIT 5");
    $stmt->execute([$cat['source_category_id']]);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($items) == 0) continue;
    
    // 分类颜色
    $colors = ['短剧'=>'#FF6B6B', '电影'=>'#4ECDC4', '电视剧'=>'#45B7D1', '动漫'=>'#96CEB4', '综艺'=>'#FFEAA7'];
    $color = $colors[$cat['name']] ?? '#666';
    $textColor = ($cat['name'] == '综艺') ? '#333' : '#fff';
    ?>
    
    <div class="category">
        <a href="/s/<?php echo urlencode($cat['name']); ?>.html" 
           class="category-title" 
           style="background:<?php echo $color; ?>;color:<?php echo $textColor; ?>">
            <?php echo $cat['name']; ?>
        </a>
        
        <div class="items">
            <?php foreach ($items as $item): ?>
            <div class="item">
                <a href="/s/<?php echo urlencode($item['title']); ?>.html" target="_blank">
                    <img src="<?php echo $item['vod_pic']; ?>" 
                         alt="<?php echo $item['title']; ?>"
                         onerror="this.style.background='#eee';this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%22150%22 height=%22200%22><rect width=%22150%22 height=%22200%22 fill=%22<?php echo $color; ?>%22/><text x=%2275%22 y=%22100%22 fill=%22white%22 text-anchor=%22middle%22><?php echo $cat['name']; ?></text></svg>';">
                    <p><?php echo $item['title']; ?></p>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endforeach; ?>
    
</body>
</html>
