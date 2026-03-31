<?php
// 批量更新文件中的"心悦搜索"为"广泛影视"
$dir = __DIR__;
$updatedFiles = 0;

function updateFiles($dir, &$updatedFiles) {
    $items = scandir($dir);
    foreach ($items as $item) {
        if ($item == '.' || $item == '..') continue;
        
        $path = $dir . DIRECTORY_SEPARATOR . $item;
        
        if (is_dir($path)) {
            updateFiles($path, $updatedFiles);
        } elseif (is_file($path)) {
            $ext = pathinfo($path, PATHINFO_EXTENSION);
            if (in_array($ext, ['php', 'html', 'htm', 'js', 'css', 'txt'])) {
                $content = file_get_contents($path);
                $originalContent = $content;
                
                // 替换"心悦搜索"为"广泛影视"
                $content = str_replace('心悦搜索', '广泛影视', $content);
                
                // 如果内容有变化，保存文件
                if ($content !== $originalContent) {
                    file_put_contents($path, $content);
                    $updatedFiles++;
                    echo "✓ 已更新: " . str_replace($dir . DIRECTORY_SEPARATOR, '', $path) . "\n";
                }
            }
        }
    }
}

echo "开始批量更新文件...\n\n";
updateFiles($dir, $updatedFiles);

echo "\n更新完成！共更新了 $updatedFiles 个文件。\n";

// 特别更新simple.php中的标题
$simpleFile = $dir . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'simple.php';
if (file_exists($simpleFile)) {
    $content = file_get_contents($simpleFile);
    $content = str_replace('<title>心悦搜索 - 图片版</title>', '<title>广泛影视 - 图片版</title>', $content);
    $content = str_replace('<h1 style="text-align:center;">心悦搜索</h1>', '<h1 style="text-align:center;">广泛影视</h1>', $content);
    file_put_contents($simpleFile, $content);
    echo "✓ 已更新simple.php的标题\n";
}

// 特别更新image_manager.php中的标题
$imageManagerFile = $dir . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'image_manager.php';
if (file_exists($imageManagerFile)) {
    $content = file_get_contents($imageManagerFile);
    $content = str_replace('<h1>心悦搜索 - 图片管理</h1>', '<h1>广泛影视 - 图片管理</h1>', $content);
    file_put_contents($imageManagerFile, $content);
    echo "✓ 已更新image_manager.php的标题\n";
}
?>