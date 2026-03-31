<?php
namespace app\common\service;

use think\Db;
use app\api\controller\Other;

class TransferService {
    /**
     * 自动转存
     */
    public function autoTransfer($resource) {
        // 检查是否已经转存
        $existingTransfer = Db::table('qf_source')
            ->where('url', $resource['url'])
            ->find();

        if ($existingTransfer && !empty($existingTransfer['my_url'])) {
            return $existingTransfer;
        }

        // 尝试转存
        try {
            $other = new Other();
            $transferResult = $other->save_url([
                'url' => $resource['url'],
                'title' => $resource['title'] ?? ''
            ]);

            if ($transferResult['code'] == 200) {
                return $transferResult['data'];
            }
        } catch (\Exception $e) {
            \think\facade\Log::error('Auto transfer error: ' . $e->getMessage());
        }

        return $resource;
    }
}