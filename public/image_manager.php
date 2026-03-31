<?php
/**
 * 心悦搜索 - 后台图片管理工具
 * 访问地址: http://localhost/image_manager.php
 */

$host = '127.0.0.1';
$port = '3306';
$dbname = 'xinyue_search';
$username = 'root';
$password = 'Xinyue@2026!db';

$pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname", $username, $password);

// 处理图片URL更新
if (isset($_POST['update_images'])) {
    $urls = $_POST['image_urls'];
    
    foreach ($urls as $id => $url) {
        if (!empty($url)) {
            $stmt = $pdo->prepare("UPDATE qf_source SET vod_pic = ? WHERE source_id = ?");
            $stmt->execute([$url, $id]);
        }
    }
    echo "<script>alert('更新成功!');location.href='image_manager.php';</script>";
}

// 获取资源列表
$stmt = $pdo->query("SELECT source_id, title, source_category_id, vod_pic FROM qf_source WHERE status = 1 AND is_delete = 0 ORDER BY source_category_id, source_id DESC LIMIT 25");
$resources = $stmt->fetchAll(PDO::FETCH_ASSOC);

$catNames = [1=>'短剧', 2=>'电影', 3=>'电视剧', 4=>'动漫', 5=>'综艺'];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>图片管理</title>
    <style>
        body { font-family: Arial; padding: 20px; max-width: 1200px; margin: 0 auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #667eea; color: #fff; }
        img { max-width: 80px; max-height: 100px; }
        input[type="text"] { width: 100%; padding: 5px; }
        .cat-1 { background: #FF6B6B; color: #fff; padding: 2px 8px; border-radius: 4px; }
        .cat-2 { background: #4ECDC4; color: #fff; padding: 2px 8px; border-radius: 4px; }
        .cat-3 { background: #45B7D1; color: #fff; padding: 2px 8px; border-radius: 4px; }
        .cat-4 { background: #96CEB4; color: #fff; padding: 2px 8px; border-radius: 4px; }
        .cat-5 { background: #FFEAA7; color: #333; padding: 2px 8px; border-radius: 4px; }
        button { background: #667eea; color: #fff; padding: 10px 20px; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h1>广泛影视 - 图片管理</h1>
    <p>在这里你可以手动输入每个资源的图片URL，然后点击保存</p>
    
    <form method="post">
        <input type="hidden" name="update_images" value="1">
        <table>
            <tr>
                <th>分类</th>
                <th>标题</th>
                <th>当前图片</th>
                <th>新图片URL</th>
            </tr>
            <?php foreach ($resources as $res): ?>
            <tr>
                <td><span class="cat-<?php echo $res['source_category_id']; ?>"><?php echo $catNames[$res['source_category_id']]; ?></span></td>
                <td><?php echo $res['title']; ?></td>
                <td><img src="<?php echo $res['vod_pic']; ?>" onerror="this.src=''"></td>
                <td><input type="text" name="image_urls[<?php echo $res['source_id']; ?>]" value="<?php echo $res['vod_pic']; ?>" placeholder="输入图片URL"></td>
            </tr>
            <?php endforeach; ?>
        </table>
        <br>
        <button type="submit">保存所有图片URL</button>
    </form>
</body>
</html>
