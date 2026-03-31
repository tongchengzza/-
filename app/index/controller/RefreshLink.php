<?php
/**
 * 刷新失效的百度链接
 * 当原有链接失效时，自动从数据库搜索新链接并转存
 */

namespace app\index\controller;

use app\model\Source as SourceModel;
use netdisk\Transfer;

class RefreshLink
{
    public function index()
    {
        $title = input('title', '');
        $source_id = input('source_id', 0);
        
        if (empty($title)) {
            return json(['code' => 400, 'msg' => '缺少标题参数']);
        }
        
        // 查找数据库中该标题的其他可用链接
        $source = SourceModel::where('title', 'like', "%{$title}%")
            ->where('status', 1)
            ->where('url', 'like', '%pan.baidu.com%')
            ->where('is_delete', 0)
            ->order('update_time', 'desc')
            ->find();
        
        if (empty($source)) {
            return json(['code' => 404, 'msg' => '未找到可用链接']);
        }
        
        // 获取原始链接
        $originalUrl = $source['url'] ?? '';
        if (empty($originalUrl)) {
            return json(['code' => 404, 'msg' => '链接为空']);
        }
        
        // 尝试转存
        $transfer = new Transfer();
        $code = '';
        if (preg_match('/\?pwd=([^,\s&]+)/', $originalUrl, $pwdMatch)) {
            $code = trim($pwdMatch[1]);
        }
        
        $urlData = [
            'url' => $originalUrl,
            'code' => $code,
            'expired_type' => 2,
            'isType' => 0,
            'ad_fid' => '',
        ];
        
        $res = $transfer->transfer($urlData);
        
        if ($res['code'] === 200 && !empty($res['data']['share_url'])) {
            $newUrl = $res['data']['share_url'];
            
            // 如果返回的链接和原始相同，说明百度返回的是假链接
            if ($newUrl === $originalUrl) {
                return json(['code' => 404, 'msg' => '链接已失效，无法转存']);
            }
            
            // 转存成功，更新数据库
            if ($source_id > 0) {
                SourceModel::where('source_id', $source_id)->update(['my_url' => $newUrl]);
            }
            
            return json([
                'code' => 200,
                'msg' => '转存成功',
                'data' => [
                    'url' => $newUrl,
                    'is_type' => 2,
                    'disk_type' => 'baidu'
                ]
            ]);
        }
        
        return json([
            'code' => 404,
            'msg' => $res['msg'] ?? '转存失败'
        ]);
    }
}
