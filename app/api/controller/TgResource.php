<?php

namespace app\api\controller;

use think\App;
use think\facade\Cache;
use think\facade\Request;
use app\api\QfShop;

/**
 * TG资源爬虫控制器
 * 从多个源抓取Telegram资源、短剧链接等
 */
class TgResource extends QfShop
{
    private $sources = [
        'tg_channels' => [
            'https://t.me/s/shortdrama_resources',
            'https://t.me/s/dramamovie',
            'https://t.me/s/share_resources_center',
        ],
        'public_apis' => [
            'https://api.peihua.info/api/search', // 皮肤资源API
            'https://cfapi.readhub.cn/search', // 备用API
        ]
    ];

    public function __construct(App $app)
    {
        parent::__construct($app);
    }

    /**
     * 从Telegram频道抓取资源
     * GET /api/tgresource/fetchTgChannels?keyword=xxx
     */
    public function fetchTgChannels()
    {
        $keyword = input('keyword', '');
        if (empty($keyword)) {
            return jerr('请输入搜索关键词');
        }

        $results = [];
        $cacheKey = 'tg_search_' . md5($keyword);
        
        // 检查缓存（30分钟）
        $cached = Cache::get($cacheKey);
        if (!empty($cached)) {
            return jok('获取成功', json_decode($cached, true));
        }

        // 模拟爬取逻辑（实际需要使用Telegram API或代理）
        foreach ($this->sources['tg_channels'] as $channel) {
            $channelResults = $this->scrapeTgChannel($channel, $keyword);
            $results = array_merge($results, $channelResults);
        }

        // 缓存结果
        Cache::set($cacheKey, json_encode($results), 1800);
        
        return jok('获取成功', $results);
    }

    /**
     * 从Telegram频道爬取单个资源
     */
    private function scrapeTgChannel($channel, $keyword)
    {
        $results = [];

        // 使用正则表达式从频道消息中提取链接（Telegram需要代理）
        $html = $this->httpGet($channel . '?s=' . urlencode($keyword), [], 15, true);
        if (empty($html)) {
            return [];
        }

        // 提取百度网盘/夸克链接
        $patterns = [
            'baidu' => '/https:\/\/pan\.baidu\.com\/s\/[^\s\'"<>]+/i',
            'quark' => '/https:\/\/pan\.quark\.cn\/s\/[^\s\'"<>]+/i',
            'uc' => '/https:\/\/drive\.uc\.cn\/[^\s\'"<>]+/i',
        ];

        foreach ($patterns as $type => $pattern) {
            if (preg_match_all($pattern, $html, $matches)) {
                foreach ($matches[0] as $url) {
                    $results[] = [
                        'title' => substr($url, 0, 50) . '...',
                        'url' => $url,
                        'type' => $type,
                        'source' => 'tg_channel',
                        'channel' => $channel,
                    ];
                }
            }
        }

        return array_slice($results, 0, 10); // 限制每个频道10个结果
    }

    /**
     * 从公开API获取资源
     * GET /api/tgresource/fetchPublicApis?keyword=xxx
     */
    public function fetchPublicApis()
    {
        $keyword = input('keyword', '');
        if (empty($keyword)) {
            return jerr('请输入搜索关键词');
        }

        $results = [];
        $cacheKey = 'public_api_search_' . md5($keyword);
        
        // 检查缓存
        $cached = Cache::get($cacheKey);
        if (!empty($cached)) {
            return jok('获取成功', json_decode($cached, true));
        }

        foreach ($this->sources['public_apis'] as $apiUrl) {
            $apiResults = $this->queryPublicApi($apiUrl, $keyword);
            $results = array_merge($results, $apiResults);
        }

        // 缓存结果
        Cache::set($cacheKey, json_encode($results), 1800);
        
        return jok('获取成功', $results);
    }

    /**
     * 查询单个公开API
     */
    private function queryPublicApi($apiUrl, $keyword)
    {
        $results = [];
        $url = $apiUrl . '?q=' . urlencode($keyword) . '&limit=20';
        
        $response = $this->httpGet($url, [
            'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
        ], 10);

        if (empty($response)) {
            return [];
        }

        $data = json_decode($response, true);
        if (empty($data) || !is_array($data)) {
            return [];
        }

        // 通用数据提取逻辑
        $items = $data['data'] ?? $data['results'] ?? $data['list'] ?? [];
        if (!is_array($items)) {
            return [];
        }

        foreach ($items as $item) {
            $title = $item['title'] ?? $item['name'] ?? '';
            $url = $item['url'] ?? $item['link'] ?? $item['shareUrl'] ?? '';
            
            if (empty($title) || empty($url)) continue;

            // 判断网盘类型
            $type = 'other';
            if (strpos($url, 'pan.baidu.com') !== false) $type = 'baidu';
            elseif (strpos($url, 'quark.cn') !== false) $type = 'quark';
            elseif (strpos($url, 'pan.xiaoe-tech.com') !== false) $type = 'xiaoe';

            $results[] = [
                'title' => $title,
                'url' => $url,
                'type' => $type,
                'source' => basename($apiUrl),
                'size' => $item['size'] ?? '',
                'updated_at' => $item['updated_at'] ?? date('Y-m-d H:i:s'),
            ];
        }

        return $results;
    }

    /**
     * HTTP GET 请求
     * @param string $url 请求URL
     * @param array $headers 请求头
     * @param int $timeout 超时时间
     * @param bool $useProxy 是否使用代理（Telegram需要代理）
     */
    private function httpGet($url, $headers = [], $timeout = 10, $useProxy = false)
    {
        try {
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

            // Telegram 使用代理
            if ($useProxy) {
                curl_setopt($ch, CURLOPT_PROXY, 'http://127.0.0.1:7897');
                curl_setopt($ch, CURLOPT_PROXYTYPE, CURLPROXY_HTTP);
            }

            // 设置User-Agent
            $defaultHeaders = [
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36'
            ];
            $allHeaders = array_merge($defaultHeaders, $headers);

            $headerArray = [];
            foreach ($allHeaders as $key => $value) {
                $headerArray[] = "$key: $value";
            }
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headerArray);

            $response = curl_exec($ch);
            curl_close($ch);

            return $response;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * 综合搜索 - 整合多个源
     * GET /api/tgresource/search?keyword=xxx
     */
    public function search()
    {
        $keyword = input('keyword', '');
        if (empty($keyword)) {
            return jerr('请输入搜索关键词');
        }

        $results = [];
        $cacheKey = 'tg_combined_search_' . md5($keyword);

        // 尝试从缓存获取
        $cached = Cache::get($cacheKey);
        if (!empty($cached)) {
            return jok('获取成功', json_decode($cached, true));
        }

        // 并行获取多个源（非阻塞）
        // 1. 公开API源
        $publicResults = $this->fetchPublicApis()['data'] ?? [];
        $results = array_merge($results, $publicResults);

        // 2. 简单的TG爬虫（可选）
        $tgResults = $this->fetchTgChannels()['data'] ?? [];
        $results = array_merge($results, $tgResults);

        // 去重并排序
        $seen = [];
        $unique = [];
        foreach ($results as $item) {
            $key = md5($item['url']);
            if (!isset($seen[$key])) {
                $seen[$key] = true;
                $unique[] = $item;
            }
        }

        // 缓存结果（1小时）
        Cache::set($cacheKey, json_encode($unique), 3600);

        return jok('获取成功', $unique);
    }
}
