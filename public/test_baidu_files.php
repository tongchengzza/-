<?php
/**
 * 测试百度网盘文件列表
 * 访问: http://127.0.0.1/test_baidu_files.php
 */
header('Content-Type: text/plain; charset=utf-8');

// 直接使用mysqli连接，不依赖think
$conn = new mysqli('127.0.0.1', 'root', 'root', 'xinyue_search');
if ($conn->connect_error) {
    die("数据库连接失败: " . $conn->connect_error);
}

$conf = $conn->query("SELECT conf_value FROM qf_conf WHERE conf_key IN ('baidu_cookie', 'baidu_file', 'baidu_file_time')");
$config = [];
while ($row = $conf->fetch_assoc()) {
    $config[$row['conf_key']] = $row['conf_value'];
}

echo "=== 配置 ===\n";
echo "baidu_file = " . ($config['baidu_file'] ?? 'NULL') . "\n";
echo "baidu_file_time = " . ($config['baidu_file_time'] ?? 'NULL') . "\n\n";

$cookie = $config['baidu_cookie'] ?? '';
echo "Cookie长度: " . strlen($cookie) . "\n\n";

if (strlen($cookie) < 50) {
    echo "Cookie太短，可能已失效!\n";
    exit;
}

// 加载 BaiduWork 类
require_once 'D:\phpstudy_pro\WWW\extend\netdisk\pan\BaiduWork.php';

$network = new \netdisk\pan\BaiduWork($cookie);
$bdstoken = $network->getBdstoken();
echo "bdstoken: $bdstoken\n";

if (is_numeric($bdstoken)) {
    echo "获取bdstoken失败，错误码: $bdstoken\n";
    exit;
}

$network->setBdstoken($bdstoken);

echo "\n=== 根目录列表 ===\n";
$rootList = $network->getDirList('/');
if (is_numeric($rootList)) {
    echo "获取根目录失败，错误码: $rootList\n";
} else {
    echo "根目录文件数: " . count($rootList) . "\n";
    $totalSize = 0;
    foreach ($rootList as $f) {
        $size = $f['size'] ?? 0;
        $totalSize += $size;
        echo "  - {$f['server_filename']} (" . round($size/1024/1024, 2) . " MB)\n";
    }
    echo "总大小: " . round($totalSize/1024/1024/1024, 2) . " GB\n";
}

echo "\n=== 临时目录列表 ===\n";
$folderName = $config['baidu_file_time'] ?? '/';
echo "文件夹名: [$folderName]\n";
$tempList = $network->getDirList($folderName);
if (is_numeric($tempList)) {
    echo "获取临时目录失败，错误码: $tempList\n";
    echo "尝试创建目录...\n";
    $createResult = $network->createDir($folderName);
    echo "创建结果: $createResult\n";
} else {
    echo "临时目录文件数: " . count($tempList) . "\n";
    $totalSize = 0;
    foreach ($tempList as $f) {
        $size = $f['size'] ?? 0;
        $totalSize += $size;
    }
    echo "总大小: " . round($totalSize/1024/1024/1024, 2) . " GB\n";
}

$conn->close();
