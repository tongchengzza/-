<?php
namespace app\common\service;

use think\Db;
use think\facade\Log;

class BaiduPanService {
    private $baiduClient;

    public function __construct() {
        // 初始化百度网盘客户端
        $this->baiduClient = $this->initBaiduClient();
    }

    /**
     * 初始化百度网盘客户端
     */
    private function initBaiduClient() {
        // 从数据库读取百度网盘 access_token 等配置
        $config = Db::table('qf_conf')->where('type', 'baidu_pan')->find();
        
        // 这里应该使用真实的百度网盘 SDK 或 HTTP 客户端
        return new \BaiduPanSDK\Client([
            'access_token' => $config['access_token'],
            'app_id' => $config['app_id']
        ]);
    }

    /**
     * 自动清理网盘空间
     */
    public function autoCleanup($threshold = 4000, $targetFree = 2000) {
        $currentUsage = $this->getDiskUsage();
        
        if ($currentUsage > $threshold * 1024 * 1024 * 1024) {
            $oldestFiles = $this->getOldestFiles($targetFree);
            $deletedFiles = [];

            foreach ($oldestFiles as $file) {
                if ($this->deleteFile($file)) {
                    $deletedFiles[] = $file;
                }
            }

            $this->logCleanup($deletedFiles);

            return [
                'total_deleted' => count($deletedFiles),
                'space_freed' => $this->calculateSpaceFreed($deletedFiles)
            ];
        }

        return ['message' => 'No cleanup needed'];
    }

    /**
     * 获取网盘使用情况（字节）
     */
    public function getDiskUsage() {
        try {
            // 调用百度网盘 API 获取网盘使用情况
            $quota = $this->baiduClient->quota();
            return $quota['used'];
        } catch (\Exception $e) {
            Log::error('获取网盘使用情况失败：' . $e->getMessage());
            
            // fallback 到数据库记录
            $usageRecord = Db::table('baidu_pan_usage')->order('created_at', 'desc')->find();
            return $usageRecord ? $usageRecord['total_size'] : 0;
        }
    }

    /**
     * 获取可用空间大小（字节）
     */
    public function getFreeDiskSpace() {
        try {
            $quota = $this->baiduClient->quota();
            return $quota['total'] - $quota['used'];
        } catch (\Exception $e) {
            Log::error('获取可用空间失败：' . $e->getMessage());
            return 0;
        }
    }

    /**
     * 获取最老的文件
     * @param int $spaceToFree 需要释放的空间大小(GB)
     */
    private function getOldestFiles($spaceToFree) {
        try {
            // 从百度网盘获取文件列表，按最后修改时间排序
            $files = $this->baiduClient->listFiles([
                'order' => 'time',
                'desc' => 1,
                'limit' => 100  // 最多获取100个文件
            ]);

            // 过滤并排序，选择最老的文件
            $oldFiles = array_filter($files, function($file) use ($spaceToFree) {
                // 排除重要文件夹和最近的文件
                $ignorePaths = ['/文档', '/图片', '/视频'];
                foreach ($ignorePaths as $path) {
                    if (strpos($file['path'], $path) === 0) {
                        return false;
                    }
                }
                return $file['size'] > 0;
            });

            // 按文件大小和修改时间排序
            usort($oldFiles, function($a, $b) {
                return $a['server_mtime'] <=> $b['server_mtime'];
            });

            // 选择足够释放空间的文件
            $selectedFiles = [];
            $totalSize = 0;
            foreach ($oldFiles as $file) {
                $selectedFiles[] = $file;
                $totalSize += $file['size'];
                
                // 转换为字节
                if ($totalSize >= $spaceToFree * 1024 * 1024 * 1024) {
                    break;
                }
            }

            return $selectedFiles;
        } catch (\Exception $e) {
            Log::error('获取最老文件失败：' . $e->getMessage());
            return [];
        }
    }

    /**
     * 删除文件
     * @param array $file 文件信息
     */
    private function deleteFile($file) {
        try {
            // 调用百度网盘 API 删除文件
            $result = $this->baiduClient->delete($file['path']);
            
            // 记录删除日志
            Db::table('file_delete_logs')->insert([
                'file_path' => $file['path'],
                'file_size' => $file['size'],
                'delete_time' => time()
            ]);

            return $result;
        } catch (\Exception $e) {
            Log::error('删除文件失败：' . $e->getMessage());
            return false;
        }
    }

    /**
     * 计算释放的空间大小
     * @param array $deletedFiles 已删除的文件列表
     */
    private function calculateSpaceFreed($deletedFiles) {
        $spaceFreed = 0;
        foreach ($deletedFiles as $file) {
            $spaceFreed += $file['size'];
        }
        return $spaceFreed;
    }

    /**
     * 记录清理日志
     */
    private function logCleanup($deletedFiles) {
        try {
            Db::table('pan_cleanup_logs')->insert([
                'timestamp' => time(),
                'deleted_files' => json_encode($deletedFiles),
                'total_deleted' => count($deletedFiles),
                'total_space_freed' => $this->calculateSpaceFreed($deletedFiles)
            ]);
        } catch (\Exception $e) {
            Log::error('记录清理日志失败：' . $e->getMessage());
        }
    }

    /**
     * 获取最近一次清理时间
     */
    private function getLastCleanupTime() {
        $lastLog = Db::table('pan_cleanup_logs')
            ->order('timestamp', 'desc')
            ->find();
        
        return $lastLog ? $lastLog['timestamp'] : null;
    }

    /**
     * 获取网盘详细状态
     */
    public function getDiskStatus() {
        return [
            'total_size' => $this->getDiskUsage(),
            'free_space' => $this->getFreeDiskSpace(),
            'last_cleanup' => $this->getLastCleanupTime()
        ];
    }
}