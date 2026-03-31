<?php

namespace app\api\controller;

use think\App;
use think\facade\Request;
use think\facade\Cache;
use app\api\QfShop;
use app\model\User as Usermodel;
use app\model\Ads as Adsmodel;
use app\model\Feedback as FeedbackModel;
use app\model\SourceCategory as SourceCategoryModel;

// 定义 ROOT_PATH 常量（如果未定义�?if (!defined('ROOT_PATH')) {
    // Tool.php �?app/api/controller/ 目录下，往�?层是WWW根目�?    // dirname(__DIR__) = app/api, dirname(__DIR__, 2) = app, dirname(__DIR__, 3) = WWW
    define('ROOT_PATH', 'D:' . DIRECTORY_SEPARATOR . 'phpstudy_pro' . DIRECTORY_SEPARATOR . 'WWW' . DIRECTORY_SEPARATOR);
}

class Tool extends QfShop
{
    /**
     * 系统配置参数
     *
     * @return void
     */
    public function getConfig()
    {
        $data = [
            'app_name'        => Config('qfshop.app_name'),
            'qcode'   => getimgurl(Config('qfshop.qcode')),
            'logo'   => getimgurl(Config('qfshop.logo')),
            'app_description'   => Config('qfshop.app_description'),
        ];
        return jok('获取成功',$data);
    }
    /**
     * 上传图片
     *
     * @return void
     */
    public function Upload()
    {
        // 获取当前登录的用户信�?        $userInfo = $this->getLoginUser();
        
        try {
            $file = request()->file('file');
        } catch (\Exception $error) {
            return jerr('上传文件失败，请检查你的文件！');
        }
        $Usermodel = new Usermodel();
        $data = $Usermodel->Upload($file, $userInfo);
        return jok('上传成功',$data);
    }

    /**
     * 根据广告位关键词获取广告图片列表
     * 
     * @return void
     */
    public function getAdsCode()
    {
        $Adsmodel = new Adsmodel();
        $data = $Adsmodel->getAdsCode(input(''));
        return jok('获取成功',$data);
    }

    /**
     * 用户反馈
     * 
     * @return void
     */
    public function feedback()
    {
        $data = input('');
        if (empty($data['content'])) {
            return jerr("请输入要看的内容");
        }
        $FeedbackModel = new FeedbackModel();
        $FeedbackModel->save(['content' => $data['content']]);
        return jok('已反�?);
    }
    
    

    /**
     * 获取首页排行榜数�?     *
     * @return void
     */
    public function ranking()
    {
        $channel = input('channel');
        $is_m = input('is_m')??0;
        
        if (empty($channel)) {
            return [];
        }
    
        // 使用 ThinkPHP 提供�?runtime_path() 函数获取 runtime 目录路径
        $cacheDir = runtime_path('cache'); // runtime/cache 目录
        if (!is_dir($cacheDir)) {
            mkdir($cacheDir, 0755, true); // 确保缓存目录存在
        }
    
        // 根据 channel 值生成缓存文件名
        $cacheFile = $cacheDir . "ranking_data_{$channel}.cache";
        $cacheTime = 12*3600; // 缓存时间�?12 小时
    
        // 检查缓存文件是否存在且在缓存时间内
        if (file_exists($cacheFile) && (time() - filemtime($cacheFile)) < $cacheTime) {
            // 从缓存中读取数据
            $data = json_decode(file_get_contents($cacheFile), true);
        } else {
            $data = [];
            if (!empty($channel)) {
                $queryParams =  array(
                    "area" =>  "全部",
                    "year" =>  "全部",
                    "channel" =>  $channel,
                    "rank_type" =>  "最�?,
                    "cate" =>  "全部",
                    "from" =>  "hot_page",
                    "start" =>  0,
                    "hit" =>  Config('qfshop.ranking_num') ?? 1,
                );
                $res = curlHelper("https://biz.quark.cn/api/trending/ranking/getYingshiRanking", "GET", null, [], $queryParams)['body'];
                $res = json_decode($res, true);
                try {
                    foreach ($res['data']['hits']['hit']['item'] as $key => $value) {
                        $data[] = array(
                            "title" => $value['title']??'',
                            "src" => $value['src']??'',
                            "ranking" => $value['ranking']??'',
                            "hot_score" => $value['hot_score']??'',
                            "desc" => $value['desc']??'',
                        );
                    }
                } catch (Exception $error) {
                    $data = [];
                }
    
                // 将数据缓存到文件�?                file_put_contents($cacheFile, json_encode($data));
            }
        }
        
        if($is_m==1){
             $ranking_m_num = Config('qfshop.ranking_m_num') ?? 6;
            $data = array_slice($data, 0, $ranking_m_num);
        }
       
        return jok('获取成功', $data);
    }


    /**
     * 网页端全网搜接口
     * mode=user 时，只返回用户自己转存的资源
     * mode=auto 时，自动转存后返回用户自己的链接
     *
     * @return void
     */
    public function Qsearch()
    {
        $title = input('title');
        $mode = input('mode', 'all');  // mode=user 只返回转存资�? mode=auto 自动转存后返�?        $list = [];


        $userAgent = Request::header('user-agent');
        // 定义常见爬虫�?User-Agent 关键�?        $bots = ['Googlebot', 'Bingbot', 'Baiduspider'];
        foreach ($bots as $bot) {
            if (strpos($userAgent, $bot) !== false) {
                return jerr('该接口禁止爬虫访�?);
            }
        }

        if (empty($title)) {
            return jok('临时资源获取成功', $list);
        }
        
        // mode=user 时，只返回用户转存的资源
        if ($mode === 'user') {
            return $this->getUserResources($title);
        }
        
        // mode=auto 时，搜索并自动转�?        if ($mode === 'auto') {
            return $this->searchAndAutoTransfer($title);
        }
        
        // 直接调用 add.php API
        $url = 'http://127.0.0.1/add.php?search=' . urlencode($title);
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $response = curl_exec($ch);
        curl_close($ch);
        
        $data = json_decode($response, true);
        if ($data && isset($data['list_path']) && is_array($data['list_path'])) {
            foreach ($data['list_path'] as $item) {
                $list[] = [
                    'title' => $item['title'] ?? '',
                    'url' => $item['url'] ?? '',
                    'disk_type' => $item['disk_type'] ?? '',
                    'disk_name' => $item['disk_name'] ?? '',
                    'code' => $item['code'] ?? ''
                ];
            }
        }

        return jok('临时资源获取成功', $list);
    }
    
    /**
     * 获取用户自己转存的资�?     */
    private function getUserResources($title)
    {
        $pdo = new \PDO('mysql:host=127.0.0.1;port=3306;dbname=xinyue_search;charset=utf8mb4', 'root', 'Xinyue@2026!db');
        
        $diskTypes = ['quark', 'alipan', 'baidu', 'uc', 'thunder'];
        $diskNames = ['夸克网盘', '阿里云盘', '百度网盘', 'UC网盘', '迅雷网盘'];
        
        $stmt = $pdo->prepare("
            SELECT source_id, title, my_url, my_code, is_type
            FROM qf_source 
            WHERE is_user = 1 AND is_delete = 0 AND title LIKE ?
            ORDER BY update_time DESC
            LIMIT 50
        ");
        $stmt->execute(['%' . $title . '%']);
        
        $list = [];
        while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
            $isType = intval($row['is_type']);
            $list[] = [
                'title' => $row['title'],
                'url' => $row['my_url'],
                'disk_type' => $diskTypes[$isType] ?? 'baidu',
                'disk_name' => $diskNames[$isType] ?? '百度网盘',
                'code' => $row['my_code']
            ];
        }
        
        return jok('获取成功', $list);
    }
    
    /**
     * 搜索并自动转存到用户网盘
     * 优先返回已转存的资源，没有则同步转存
     */
    private function searchAndAutoTransfer($title)
    {
        // 先查数据库，看有没有已转存的
        $pdo = new \PDO('mysql:host=127.0.0.1;port=3306;dbname=xinyue_search;charset=utf8mb4', 'root', 'Xinyue@2026!db');
        
