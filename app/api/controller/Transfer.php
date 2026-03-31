<?php
namespace app\api\controller;

/**
 * 直接转存接口
 */
class Transfer
{
    /**
     * 转存网盘资源
     */
    public function save()
    {
        $title = input('title', '');
        $url = input('url', '');
        $code = input('code', '');
        $stoken = input('stoken', '');
        
        if (empty($url)) {
            return jerr("参数不对");
        }
        
        // 尝试解密URL（如果前端传的是加密URL）
        $decryptedUrl = decryptObject($url);
        if ($decryptedUrl !== null && !empty($decryptedUrl)) {
            $url = $decryptedUrl;
        } else {
            // 解密失败，尝试URL解码（前端使用encodeURIComponent编码）
            $url = urldecode($url);
        }
        
        // 构建 URL 数据
        $urlData = [
            'url' => $url,
            'code' => $code,
            'expired_type' => 2, // 临时
            'ad_fid' => '',
            'isType' => 0, // 转存模式
            'stoken' => $stoken,
        ];
        
        // 调用转存
        $transfer = new \netdisk\Transfer();
        $res = $transfer->transfer($urlData);
        
        if ($res['code'] !== 200) {
            return jerr($res['message'] ?? '转存失败');
        }
        
        // 返回转存结果
        return jok('转存成功', [
            'title' => $title ?: $res['data']['title'] ?? '',
            'share_url' => $res['data']['share_url'] ?? '',
            'stoken' => $res['data']['stoken'] ?? '',
        ]);
    }

    /**
     * 自动清理百度网盘转存文件夹
     * 当空间达到阈值时，自动删除最老的文件释放空间
     */
    public function cleanup()
    {
        $thresholdGB = input('threshold', 4000);
        $targetFreeGB = input('target_free', 2000);
        $folderName = input('folder_name', null);
        $dryRun = input('dry_run', false);
        
        $pan = new \netdisk\pan\BaiduPan();
        $result = $pan->autoCleanup($folderName, $thresholdGB, $targetFreeGB, $dryRun);
        
        if ($result['success']) {
            return jok($result['message'], $result);
        } else {
            return jerr($result['message'] ?? '清理失败');
        }
    }
}
