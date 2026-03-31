<?php
/**
 * 强制清除所有缓存
 */

header('Content-Type: text/plain; charset=utf-8');

echo "强制清除所有缓存\n";
echo str_repeat("=", 50) . "\n\n";

// 1. 删除 runtime 目录下所有文件
echo "【1】清理 runtime 目录\n";
function deleteDir($dir) {
    if (!is_dir($dir)) return;
    $files = array_diff(scandir($dir), array('.','..'));
    foreach ($files as $file) {
        $path = $dir . '/' . $file;
        is_dir($path) ? deleteDir($path) : unlink($path);
    }
}

$runtimeDir = 'D:/phpstudy_pro/WWW/runtime';
if (is_dir($runtimeDir)) {
    deleteDir($runtimeDir);
    echo "✓ runtime 目录已清空\n";
}

// 重新创建必要的目录
@mkdir($runtimeDir . '/cache', 0777, true);
@mkdir($runtimeDir . '/temp', 0777, true);
@mkdir($runtimeDir . '/api/cache', 0777, true);
echo "✓ 重建缓存目录\n";

// 2. 重新生成缓存
echo "\n【2】重新生成数据缓存\n";

$host = '127.0.0.1';
$port = '3306';
$dbname = 'xinyue_search';
$username = 'root';
$password = 'Xinyue@2026!db';

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("数据库连接失败: " . $e->getMessage() . "\n");
}

$cacheDir = 'D:/phpstudy_pro/WWW/runtime/api/cache';
$stmt = $pdo->query("SELECT source_category_id, name FROM qf_source_category WHERE status = 0 ORDER BY sort DESC");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($categories as $cat) {
    $catId = intval($cat['source_category_id']);
    $catName = $cat['name'];
    
    $sql = "SELECT source_id as id, title, vod_pic as src, create_time as time FROM qf_source WHERE source_category_id = $catId AND status = 1 AND is_delete = 0 AND is_time = 0 ORDER BY create_time DESC LIMIT 5";
    $stmt = $pdo->query($sql);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($items as $key => $item) {
        $items[$key]['times'] = substr($item['time'], 5, 5);
        unset($items[$key]['time']);
    }
    
    $cacheFile = $cacheDir . '/ranking_data_' . $catName . '.cache';
    file_put_contents($cacheFile, json_encode($items, JSON_UNESCAPED_UNICODE));
    echo "✓ $catName: " . count($items) . " 条\n";
}

// 3. 检查并修复文件权限
echo "\n【3】检查文件权限\n";
$imgDir = 'D:/phpstudy_pro/WWW/public/static/images';
if (is_dir($imgDir)) {
    chmod($imgDir, 0755);
    $files = glob($imgDir . '/*');
    foreach ($files as $file) {
        chmod($file, 0644);
    }
    echo "✓ 图片目录权限已设置\n";
}

// 4. 创建测试文件
echo "\n【4】创建测试文件\n";
$testContent = '<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><rect width="100" height="100" fill="#FF0000"/></svg>';
file_put_contents($imgDir . '/test.svg', $testContent);
echo "✓ 测试图片已创建\n";

echo "\n" . str_repeat("=", 50) . "\n";
echo "✅ 全部完成！\n";
echo str_repeat("=", 50) . "\n";
echo "\n请执行以下操作：\n";
echo "1. 访问测试: http://localhost/static/images/test.svg\n";
echo "   如果能看到红色方块，说明图片路径正确\n";
echo "2. 然后访问: http://localhost/\n";
echo "3. 按 Ctrl+F5 强制刷新\n";
echo "\n如果还不行，请重启小皮面板(phpStudy)\n";
