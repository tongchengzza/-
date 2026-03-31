<?php
namespace app\common\service;

use think\Db;

class ResourceService {
    /**
     * 本地数据库搜索
     */
    public function searchLocalResources($title, $drive = 'all', $page = 1, $limit = 20) {
        $query = Db::table('qf_source')
            ->where('title', 'like', "%{$title}%");

        // 根据网盘类型过滤
        if ($drive === 'baidu') {
            $query->where('is_type', 1);
        } elseif ($drive === 'quark') {
            $query->where('is_type', 0);
        }

        return $query->page($page, $limit)->select();
    }

    /**
     * 外部API搜索
     */
    public function searchExternalResources($title) {
        $externalApis = [
            'pan_baidu_api' => 'https://api.example.com/baidu/search',
            'pan_quark_api' => 'https://api.example.com/quark/search',
            'movie_resource_api' => 'https://api.example.com/movie/search'
        ];

        $allResults = [];

        foreach ($externalApis as $apiName => $apiUrl) {
            try {
                $response = \think\facade\Http::get($apiUrl, [
                    'title' => $title,
                    'token' => config("external_apis.{$apiName}_token")
                ]);

                if ($response->getCode() == 200) {
                    $results = json_decode($response->getBody(), true);
                    $allResults = array_merge($allResults, $results);
                }
            } catch (\Exception $e) {
                // 记录API调用错误，但不中断整个搜索
                \think\facade\Log::error("External API {$apiName} error: " . $e->getMessage());
            }
        }

        return $this->filterHighQualityResults($allResults);
    }

    /**
     * 过滤高质量资源
     */
    private function filterHighQualityResults($results) {
        return array_filter($results, function($item) {
            // 资源质量过滤标准
            return 
                isset($item['file_size']) && $item['file_size'] > 100 * 1024 * 1024 && // 大于100MB
                isset($item['resolution']) && $item['resolution'] >= 720 && // 至少720p
                !$this->isDuplicate($item);
        });
    }

    /**
     * 去重
     */
    private function isDuplicate($item) {
        // 实现去重逻辑
        return Db::table('qf_source')
            ->where('url', $item['url'])
            ->count() > 0;
    }

    /**
     * 合并和去重结果
     */
    public function mergeAndDeduplicate($localResults, $externalResults) {
        $mergedResults = array_merge($localResults, $externalResults);
        
        // 根据 URL 去重
        $uniqueResults = array_reduce($mergedResults, function($carry, $item) {
            $carry[$item['url']] = $item;
            return $carry;
        }, []);

        return array_values($uniqueResults);
    }
}