<?php
// 查找硬编码的数据库连接
$dir = __DIR__;
$filesWithHardcodedDB = [];

function searchHardcodedDB($dir, &$files) {
    $items = scandir($dir);
    foreach ($items as $item) {
        if ($item == '.' || $item == '..') continue;
        
        $path = $dir . DIRECTORY_SEPARATOR . $item;
        
        if (is_dir($path)) {
            // 跳过一些目录
            if (in_array($item, ['vendor', 'node_modules', '.git'])) {
                continue;
            }
            searchHardcodedDB($path, $files);
        } elseif (is_file($path)) {
            $ext = pathinfo($path, PATHINFO_EXTENSION);
            if ($ext == 'php') {
                $content = file_get_contents($path);
                
                // 查找硬编码的数据库连接
                $patterns = [
                    '/new PDO\(/i',
                    '/mysql_connect\(/i',
                    '/mysqli_connect\(/i',
                    "/host.*=.*['\"]127\.0\.0\.1['\"]/i",
                    "/host.*=.*['\"]localhost['\"]/i",
                    "/username.*=.*['\"]root['\"]/i",
                    "/password.*=.*['\"]Xinyue@2026!db['\"]/i",
                    "/dbname.*=.*['\"]xinyue_search['\"]/i",
                ];
                
                foreach ($patterns as $pattern) {
                    if (preg_match($pattern, $content)) {
                        $files[] = $path;
                        break;
                    }
                }
            }
        }
    }
}

echo "搜索硬编码的数据库连接...\n\n";
searchHardcodedDB($dir, $filesWithHardcodedDB);

if (count($filesWithHardcodedDB) > 0) {
    echo "找到 " . count($filesWithHardcodedDB) . " 个文件包含硬编码的数据库连接：\n\n";
    
    $uniqueFiles = array_unique($filesWithHardcodedDB);
    foreach ($uniqueFiles as $file) {
        echo "- " . str_replace($dir . DIRECTORY_SEPARATOR, '', $file) . "\n";
        
        // 显示相关代码片段
        $content = file_get_contents($file);
        $lines = explode("\n", $content);
        
        echo "  相关代码：\n";
        $found = false;
        foreach ($lines as $lineNum => $line) {
            if (preg_match('/(new PDO|mysql_connect|mysqli_connect|host.*=.*[\'"]|username.*=.*[\'"]|password.*=.*[\'"]|dbname.*=.*[\'"])/i', $line)) {
                echo "  行 " . ($lineNum + 1) . ": " . trim($line) . "\n";
                $found = true;
            }
        }
        if (!$found) {
            echo "  （未找到具体行）\n";
        }
        echo "\n";
    }
    
    echo "\n建议：\n";
    echo "1. 将这些硬编码的数据库配置改为从.env文件读取\n";
    echo "2. 或者创建统一的数据库连接函数\n";
    echo "3. 对于ThinkPHP项目，应该使用框架的数据库配置\n";
} else {
    echo "未找到硬编码的数据库连接。\n";
}
?>