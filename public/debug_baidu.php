<?php
/**
 * 百度网盘清理调试
 */
header('Content-Type: text/plain; charset=utf-8');
require __DIR__ . '/think';

$cookie = \think\Db::query("SELECT conf_value FROM qf_conf WHERE conf_key='baidu_cookie'");
$cookie = $cookie[0]['conf_value'] ?? '';
echo "Cookie length: " . strlen($cookie) . "\n\n";

$network = new \netdisk\pan\BaiduWork($cookie);
$bdstoken = $network->getBdstoken();
echo "bdstoken: $bdstoken\n";
if (is_numeric($bdstoken)) {
    echo "Failed to get bdstoken\n";
    exit;
}
$network->setBdstoken($bdstoken);

// 获取根目录
$rootList = $network->getDirList('/');
echo "Root list type: " . gettype($rootList) . "\n";
if (is_numeric($rootList)) {
    echo "Error getting root list: $rootList\n";
    exit;
}
echo "Root items: " . count($rootList) . "\n\n";

// 查找匹配的文件夹
$matched = [];
foreach ($rootList as $item) {
    if ($item['isdir'] == 1) {
        $fname = $item['server_filename'];
        if (strpos($fname, '百度临时资源目录') === 0) {
            $matched[] = $fname;
        }
    }
}
echo "Matched folders: " . count($matched) . "\n";
foreach (array_slice($matched, 0, 5) as $m) {
    echo "  - $m\n";
}
if (count($matched) > 5) {
    echo "  ... and " . (count($matched) - 5) . " more\n";
}

// 检查第一个文件夹的内容
if (count($matched) > 0) {
    $first = $matched[0];
    echo "\nChecking first folder: $first\n";
    $subList = $network->getDirList("/$first");
    if (is_numeric($subList)) {
        echo "  Error getting sublist: $subList\n";
    } else {
        echo "  Sub-items: " . count($subList) . "\n";
        $totalSize = 0;
        foreach ($subList as $f) {
            $totalSize += $f['size'] ?? 0;
        }
        echo "  Total size: " . round($totalSize/1024/1024/1024, 4) . " GB\n";
        foreach (array_slice($subList, 0, 3) as $f) {
            echo "    - {$f['server_filename']} | size={$f['size']} | isdir={$f['isdir']}\n";
        }
    }
}
