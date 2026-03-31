<?php
/**
 * 直接查看前台HTML源码
 */

// 模拟前台页面逻辑
$host = '127.0.0.1';
$port = '3306';
$dbname = 'xinyue_search';
$username = 'root';
$password = 'Xinyue@2026!db';

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("数据库连接失败: " . $e->getMessage());
}

// 读取配置
$stmt = $pdo->query("SELECT conf_key, conf_value FROM qf_conf WHERE conf_key IN ('ranking_type', 'ranking_num', 'ranking_m_num')");
$config = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $config[$row['conf_key']] = $row['conf_value'];
}

// 读取分类
$stmt = $pdo->query("SELECT source_category_id, name, image FROM qf_source_category WHERE status = 0 ORDER BY sort DESC");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 读取缓存数据
$cacheDir = 'D:/phpstudy_pro/WWW/runtime/api/cache';
$hotList = [];
foreach ($categories as $cat) {
    $cacheFile = $cacheDir . '/ranking_data_' . $cat['name'] . '.cache';
    if (file_exists($cacheFile)) {
        $list = json_decode(file_get_contents($cacheFile), true);
        $hotList[] = [
            'name' => $cat['name'],
            'image' => $cat['image'],
            'list' => $list
        ];
    }
}

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>前台页面HTML检查</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
        .section { background: #fff; padding: 20px; margin: 20px 0; border-radius: 8px; }
        .item { display: inline-block; margin: 10px; text-align: center; vertical-align: top; }
        .item img { width: 150px; height: 200px; border: 2px solid #ddd; display: block; }
        .nav-img { width: 200px; height: 60px; border: 2px solid #007bff; }
        pre { background: #f0f0f0; padding: 10px; overflow: auto; }
        .error { color: red; }
        .success { color: green; }
    </style>
</head>
<body>
    <h1>前台页面HTML检查</h1>
    
    <div class="section">
        <h2>配置信息</h2>
        <pre><?php print_r($config); ?></pre>
    </div>
    
    <div class="section">
        <h2>分类信息</h2>
        <pre><?php print_r($categories); ?></pre>
    </div>
    
    <div class="section">
        <h2>缓存数据</h2>
        <pre><?php print_r($hotList); ?></pre>
    </div>
    
    <div class="section">
        <h2>实际渲染效果</h2>
        <?php foreach ($hotList as $vo): ?>
        <div style="margin: 20px 0; border: 1px solid #ccc; padding: 10px;">
            <h3>
                <?php if (!empty($vo['image'])): ?>
                <a href="/s/<?php echo urlencode($vo['name']); ?>.html" target="_blank">
                    <img src="<?php echo $vo['image']; ?>" alt="<?php echo $vo['name']; ?>" class="nav-img">
                </a>
                <?php else: ?>
                <a href="/s/<?php echo urlencode($vo['name']); ?>.html" target="_blank"><?php echo $vo['name']; ?></a>
                <?php endif; ?>
            </h3>
            
            <?php if ($config['ranking_type'] == 1): ?>
            <div>
                <?php foreach ($vo['list'] as $key => $vos): ?>
                <div class="item">
                    <a href="/s/<?php echo urlencode($vos['title']); ?>.html" target="_blank">
                        <?php if (!empty($vos['src'])): ?>
                        <img src="<?php echo $vos['src']; ?>" alt="<?php echo $vos['title']; ?>">
                        <?php else: ?>
                        <div style="width:150px;height:200px;background:#eee;display:flex;align-items:center;justify-content:center;">
                            <?php echo mb_substr($vos['title'], 0, 8); ?>
                        </div>
                        <?php endif; ?>
                    </a>
                    <p><?php echo $vos['title']; ?></p>
                    <small class="<?php echo file_exists('D:/phpstudy_pro/WWW/public' . $vos['src']) ? 'success' : 'error'; ?>">
                        <?php echo $vos['src']; ?> (<?php echo file_exists('D:/phpstudy_pro/WWW/public' . $vos['src']) ? '文件存在' : '文件不存在'; ?>)
                    </small>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>
    
    <div class="section">
        <h2>文件检查</h2>
        <?php
        foreach ($hotList as $vo) {
            foreach ($vo['list'] as $vos) {
                $filepath = 'D:/phpstudy_pro/WWW/public' . $vos['src'];
                echo $vos['src'] . ': ';
                if (file_exists($filepath)) {
                    echo '<span class="success">存在 (' . filesize($filepath) . ' bytes)</span>';
                } else {
                    echo '<span class="error">不存在</span>';
                }
                echo '<br>';
            }
        }
        ?>
    </div>
</body>
</html>
