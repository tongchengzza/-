<?php
/**
 * 百度网盘自动清理脚本（独立运行版）
 * 
 * 用法: php cleanup_baidu.php [threshold] [target_free]
 * 
 * threshold: 触发清理的阈值(GB)，默认4000GB
 * target_free: 需要释放的空间(GB)，默认2000GB
 */

// 获取参数
$thresholdGB = isset($argv[1]) ? floatval($argv[1]) : 4000;
$targetFreeGB = isset($argv[2]) ? floatval($argv[2]) : 2000;

// 手动加载所需的类文件（不依赖think入口）
spl_autoload_register(function ($class) {
    $classFile = __DIR__ . '/extend/' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($classFile)) {
        require_once $classFile;
    }
});

echo "[" . date('Y-m-d H:i:s') . "] 开始百度网盘清理...\n";
echo "阈值: {$thresholdGB}GB, 目标释放: {$targetFreeGB}GB\n\n";

try {
    $baiduPan = new \netdisk\pan\BaiduPan();
    $result = $baiduPan->autoCleanup(
        $folderName = null,      // 使用默认临时转存目录
        $thresholdGB,            // 触发清理的阈值
        $targetFreeGB,          // 需要释放的空间
        false                   // 执行删除（不是试运行）
    );
    
    echo "结果: " . $result['message'] . "\n";
    
    if ($result['success']) {
        echo "清理统计:\n";
        echo "  - 删除文件数: " . ($result['deleted_count'] ?? 0) . "\n";
        echo "  - 释放空间: " . ($result['freed_size_gb'] ?? 0) . "GB\n";
    }
    
} catch (Exception $e) {
    echo "错误: " . $e->getMessage() . "\n";
}

echo "\n[" . date('Y-m-d H:i:s') . "] 清理完成\n";
