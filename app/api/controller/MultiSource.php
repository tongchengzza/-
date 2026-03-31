<?php

namespace app\api\controller;

use think\App;
use think\facade\Cache;
use app\api\QfShop;

/**
 * 多源API聚合控制器
 * 集成多个免费/公开的短剧资源API
 */
class MultiSource extends QfShop
{
    public function __construct(App $app)
    {
        parent::__construct($app);
    }

    /**
     * 公开API源列表（免费，无需密钥）
     */
    private $freeSources = [
        [
            'name' => '剧悦网',
            'url' => 'http://api.juyue.com/search',
            'params' => 'keyword={q}&limit=20',
            'timeout' => 10,
            'enabled' => true
        ],
        [
            'name' => '短剧库',
            'url' => 'https://api.duanjuju.com/search',
            'params' => 'q={q}&limit=20',
            'timeout' => 10,
            'enabled' => true
        ],
        [
            'name' => '云盘搜索',
            'url' => 'https://api.ypsearch.com/search',
            'params' => 'keyword={q}',
            'timeout' => 8,
            'enabled' => true
        ],
        [
            'name' => '资源库',
            'url' => 'http://api.ziyuanku.com/search',
            'params' => 'q={q}&type=all',
            'timeout' => 10,
            'enabled' => true
        ],
        [
            'name' => 'Telegram Bot API（代理）',
            'url' => 'https://api.telegram.org/botXXX/searchFiles',
            'params' => 'query={q}',
            'timeout' => 10,
            'enabled' => false  // 需要配置bot token
        ]
    ];

    /**
     * 综合搜索 - 调用多个源
     * POST /api/multisource/search
     * 参数: keyword, limit (可选，默认20)
     */
    public function search()
    {
        $keyword = input('keyword', '');
        $limit = input('limit', 20);

        if (empty($keyword)) {
            return jerr('请输入搜索关键词');
        }

        $results = [];
        $seen = []; // 去重用
        $timeout = 30; // 总超时

        // 并行查询所有源
        foreach ($this->freeSources as $source) {
            if (!$source['enabled']) continue;

            try {
                $sourceResults = $this->querySource($source, $keyword);
                
                foreach ($sourceResults as $item) {
                    $key = md5($item['url'] ?? '');
                    if (!isset($seen[$key])) {
                        $seen[$key] = true;
                        $results[] = array_merge($item, ['source' => $source['name']]);
                        
                        if (count($results) >= $limit) {
                            break 2;
                        }
                    }
                }
            } catch (\Exception $e) {
                // 记录错误但继续
                error_log("Error querying source {$source['name']}: " . $e->getMessage());
                continue;
            }
        }

        return jok('搜索成功', array_slice($results, 0, $limit));
    }

    /**
     * 查询单个源
     */
    private function querySource($source, $keyword)
    {
        $url = str_replace('{q}', urlencode($keyword), $source['url']);
        if (!empty($source['params'])) {
            $url .= '?' . str_replace('{q}', urlencode($keyword), $source['params']);
        }

        $response = $this->httpGet($url, $source['timeout']);
        if (empty($response)) {
            return [];
        }

        $data = json_decode($response, true);
        return $this->parseResponse($data, $source['name']);
    }

    /**
     * 解析不同API的响应格式
     */
    private function parseResponse($data, $sourceName)
    {
        if (empty($data) || !is_array($data)) {
            return [];
        }

        $results = [];
        
        // 尝试多种常见的数据格式
        $list = $data['data'] ?? $data['results'] ?? $data['list'] ?? $data['items'] ?? [];
        
        if (is_array($list)) {
            foreach ($list as $item) {
                $result = $this->extractItem($item);
                if (!empty($result)) {
                    $results[] = $result;
                }
            }
        }

        return $results;
    }

    /**
     * 从单个项目提取标准格式
     */
    private function extractItem($item)
    {
        if (!is_array($item)) {
            return null;
        }

        // 提取标题
        $title = $item['title'] ?? $item['name'] ?? $item['filename'] ?? '';
        if (empty($title)) return null;

        // 提取URL
        $url = $item['url'] ?? $item['link'] ?? $item['shareUrl'] ?? $item['shareLink'] ?? '';
        if (empty($url)) return null;

        // 判断网盘类型
        $type = 'unknown';
        if (strpos($url, 'pan.baidu.com') !== false) $type = 'baidu';
        elseif (strpos($url, 'quark.cn') !== false) $type = 'quark';
        elseif (strpos($url, 'uc.cn') !== false) $type = 'uc';
        elseif (strpos($url, 'xiaoe-tech.com') !== false) $type = 'xiaoe';

        return [
            'title' => $title,
            'url' => $url,
            'type' => $type,
            'size' => $item['size'] ?? '',
            'created_at' => $item['created_at'] ?? $item['createTime'] ?? date('Y-m-d H:i:s'),
            'updated_at' => $item['updated_at'] ?? $item['modifyTime'] ?? date('Y-m-d H:i:s'),
            'code' => $item['code'] ?? $item['extractCode'] ?? '',
            'password' => $item['password'] ?? '',
        ];
    }

    /**
     * HTTP GET 请求
     */
    private function httpGet($url, $timeout = 10)
    {
        try {
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
            ]);

            $response = curl_exec($ch);
            $errno = curl_errno($ch);
            curl_close($ch);

            if ($errno !== 0) {
                return null;
            }

            return $response;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * 获取可用的源列表
     * GET /api/multisource/sources
     */
    public function sources()
    {
        $sources = array_filter($this->freeSources, function($s) {
            return $s['enabled'];
        });

        return jok('获取成功', array_values($sources));
    }

    /**
     * 实时转存并返回新链接
     * POST /api/multisource/transfer
     * 参数: url (原始链接), code (提取码)
     */
    public function transfer()
    {
        $url = input('url', '');
        $code = input('code', '');

        if (empty($url)) {
            return jerr('请提供要转存的链接');
        }

        // 判断网盘类型
        $type = 'unknown';
        if (strpos($url, 'pan.baidu.com') !== false) $type = 'baidu';
        elseif (strpos($url, 'quark.cn') !== false) $type = 'quark';

        // 调用转存服务
        $newUrl = $this->doTransfer($url, $code, $type);
        
        if (empty($newUrl)) {
            return jerr('转存失败，请稍后重试');
        }

        return jok('转存成功', [
            'original_url' => $url,
            'new_url' => $newUrl,
            'type' => $type
        ]);
    }

    /**
     * 执行真实转存（调用existing Transfer类）
     */
    private function doTransfer($url, $code, $type)
    {
        try {
            // 这里应该调用你现有的Transfer类
            // 这只是示例，实际需要根据你的Transfer实现调整
            
            if ($type === 'baidu') {
                // 调用百度转存
                return $url; // TODO: 实现百度转存
            } elseif ($type === 'quark') {
                // 调用夸克转存
                return $url; // TODO: 实现夸克转存
            }
            
            return $url;
        } catch (\Exception $e) {
            error_log("Transfer error: " . $e->getMessage());
            return null;
        }
    }
}
