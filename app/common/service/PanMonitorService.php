<?php
namespace app\common\service;

use think\Db;
use think\facade\Log;
use think\facade\Config;
use think\facade\Mail;

class PanMonitorService {
    /**
     * 监控网盘清理过程
     */
    public function monitorCleanup($cleanupResult) {
        // 记录详细日志
        $this->writeDetailedLog($cleanupResult);

        // 如果清理异常，发送通知
        if ($this->isCleanupAbnormal($cleanupResult)) {
            $this->sendAlertNotification($cleanupResult);
        }
    }

    /**
     * 写入详细日志
     */
    private function writeDetailedLog($result) {
        Log::channel('pan_cleanup')->info('网盘清理详情', $result);
    }

    /**
     * 检查清理是否异常
     */
    private function isCleanupAbnormal($result) {
        // 如果清理的文件数量过多或空间释放异常
        return 
            $result['total_deleted'] > 50 ||  // 删除文件数超过50个
            $result['space_freed'] > 2 * 1024 * 1024 * 1024;  // 释放空间超过2TB
    }

    /**
     * 发送告警通知
     */
    private function sendAlertNotification($result) {
        $notifyEmail = Config::get('baidu_pan.monitoring.notify_email');
        
        try {
            Mail::send($notifyEmail, '百度网盘清理异常告警', 'pan_cleanup_alert', [
                'result' => $result,
                'time' => date('Y-m-d H:i:s')
            ]);
        } catch (\Exception $e) {
            Log::error('告警通知发送失败：' . $e->getMessage());
        }
    }

    /**
     * 定期清理过期日志
     */
    public function cleanupOldLogs() {
        $retentionDays = Config::get('baidu_pan.monitoring.log_retention_days', 90);
        
        // 删除超过保留期的清理日志
        Db::table('pan_cleanup_logs')
            ->where('timestamp', '<', strtotime("-{$retentionDays} days"))
            ->delete();
    }
}