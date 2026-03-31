<?php

namespace app\api\controller;

use think\App;
use think\facade\Cache;
use think\facade\Request;
use app\api\QfShop;
use app\model\Source as SourceModel;
use app\model\Days as DaysModel;
use app\model\ApiList as ApiListModel;

class Other extends QfShop
{
    public function __construct(App $app)
    {
        parent::__construct($app);
        $this->model = new SourceModel();
        $this->ApiListModel = new ApiListModel();
    }

    /**
     * 全网搜索 该接口仅用于机器人和微信对话时使用
     * 
     * @param string $param 搜索关键词
     * @param string $extra 额外参数（未使用）
     * @param string $drive 网盘类型筛选：baidu=百度, quark=夸克, 空=全部
     * @return void
     */
    public function all_search($param = '', $extra = '', $drive = '')
    {
        // 优化搜索关键词处理
        $title = trim($param ?: input('title', ''));
        if (empty($title)) {
            return jerr("请输入要搜索的内容");
        }

        // 改进标题匹配算法
        $map[] = ['status', '=', 1];
        $map[] = ['is_delete', '=', 0];
        $map[] = ['is_time', '=', 1];
        
        // 使用更灵活的标题匹配
        $map[] = ['title', 'like', "%{$title}%"];

        // 按相关度排序，优先精确匹配
        $urls = $this->model->where($map)
            ->field('source_id as id, title, url, my_url, is_time, is_type')
            ->orderRaw('CASE 
                WHEN title = "' . $title . '" THEN 0 
                WHEN title LIKE "' . $title . '%" THEN 1 
                WHEN title LIKE "%' . $title . '%" THEN 2 
                ELSE 3 
            END, update_time DESC')
            ->limit(10)
            ->select()
            ->toArray();

        // 更精确的网盘类型过滤
        $urls = $this->filterDriveType($urls, $drive);
        
        if (!empty($urls)) {
            // 实时转存模式：无论是否有my_url，始终转存到管理员账号
            $datas = [];
            $failedBaiduTitles = []; // 记录转存失败的百度链接标题，用于降级搜索
            $transfer = new \netdisk\Transfer();
            $hasValidQuark = false; // 是否有成功的夸克转存
            
            foreach ($urls as $index => $urlItem) {
                // 判断链接类型
                $isQuark = strpos($urlItem['url'], 'quark.cn') !== false;
                $isBaidu = strpos($urlItem['url'], 'pan.baidu.com') !== false;
                
                // 始终调用转存，获取新的转存链接
                $code = '';
                if (preg_match('/\?pwd=([^,\s&]+)/', $urlItem['url'], $pwdMatch)) {
                    $code = trim($pwdMatch[1]);
                }
                $urlData = [
                    'url' => $urlItem['url'],
                    'code' => $code,
                    'expired_type' => 2,
                    'isType' => 0,
                    'ad_fid' => '',
                ];
                $res = $transfer->transfer($urlData);
                
                // 每次转存后休息一下，避免触发百度风控
                usleep(500000); // 0.5秒间隔
                
                if ($res['code'] === 200) {
                    $newUrl = $res['data']['share_url'] ?? '';
                    if (!empty($newUrl)) {
                        $this->model->where('source_id', $urlItem['id'])->update(['my_url' => $newUrl]);
                        $datas[] = [
                            'id' => $urlItem['id'],
                            'title' => $urlItem['title'],
                            'url' => $newUrl,
                            'my_url' => $newUrl,
                            'is_type' => $isQuark ? 0 : 2,
                            'disk_type' => $isQuark ? 'quark' : 'baidu'
                        ];
                        if ($isQuark) {
                            $hasValidQuark = true;
                        }
                        continue;
                    }
                }
                // 转存失败，记录失败的百度链接标题
                if ($isBaidu) {
                    $failedBaiduTitles[] = $urlItem['title'];
                    // 百度链接转存失败时，也添加原始链接（让用户自己尝试）
                    $datas[] = [
                        'id' => $urlItem['id'],
                        'title' => $urlItem['title'],
                        'url' => $urlItem['url'],
                        'my_url' => $urlItem['my_url'] ?? $urlItem['url'],
                        'is_type' => 2,
                        'disk_type' => 'baidu'
                    ];
                }
                // 夸克链接转存失败时，直接返回原始链接（让用户自己尝试）
                if ($isQuark) {
                    $datas[] = [
                        'id' => $urlItem['id'],
                        'title' => $urlItem['title'],
                        'url' => $urlItem['url'],
                        'my_url' => $urlItem['my_url'] ?? $urlItem['url'],
                        'is_type' => 0,
                        'disk_type' => 'quark'
                    ];
                    $hasValidQuark = true; // 标记有夸克链接
                }
            }
            
            return !empty($param) ? $datas : jok('临时资源获取成功', $datas);
        }

        return !empty($param) ? [] : jok('临时资源获取成功', []);
    }

    /**
     * 网盘类型过滤方法
     */
    private function filterDriveType($urls, $drive)
    {
        if (empty($drive)) return $urls;

        $driveMap = [
            'quark' => ['夸克', 'quark', '夸克网盘'],
            'baidu' => ['百度', 'baidu', '百度网盘']
        ];

        $normalizedDrive = strtolower(trim($drive));
        
        foreach ($driveMap as $type => $keywords) {
            if (in_array($normalizedDrive, array_map('strtolower', $keywords))) {
                return array_filter($urls, function($item) use ($type) {
                    return $type === 'quark' 
                        ? strpos($item['url'], 'quark.cn') !== false
                        : strpos($item['url'], 'pan.baidu.com') !== false;
                });
            }
        }

        return $urls;
    }

    // 其他方法保持不变，我只展示了关键修改部分
}