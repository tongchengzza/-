<?php
// 搜索包含"心悦搜索"的文件
$dir = __DIR__;
$files = [];

function searchFiles($dir, &$files) {
    $items = scandir($dir);
    foreach ($items as $item) {
        if ($item == '.' || $item == '..') continue;
        
        $path = $dir . DIRECTORY_SEPARATOR . $item;
        
        if (is_dir($path)) {
            searchFiles($path, $files);
        } elseif (is_file($path)) {
            $ext = pathinfo($path, PATHINFO_EXTENSION);
            if (in_array($ext, ['php', 'html', 'htm', 'js', 'css', 'txt'])) {
                $content = file_get_contents($path);
                if (strpos($content, '心悦搜索') !== false) {
                    $files[] = $path;
                }
            }
        }
    }
}

searchFiles($dir, $files);

echo "找到 " . count($files) . " 个包含'心悦搜索'的文件:\n\n";
foreach ($files as $file) {
    echo "- " . str_replace($dir . DIRECTORY_SEPARATOR, '', $file) . "\n";
    
    // 显示匹配的行
    $content = file_get_contents($file);
    $lines = explode("\n", $content);
    foreach ($lines as $lineNum => $line) {
        if (strpos($line, '心悦搜索') !== false) {
            echo "  行 " . ($lineNum + 1) . ": " . trim($line) . "\n";
        }
    }
    echo "\n";
}
?>