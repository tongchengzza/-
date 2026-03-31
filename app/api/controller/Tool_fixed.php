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
use netdisk\pan\BaiduWork;
use netdisk\pan\QuarkPan;

// 定义 ROOT_PATH 常量（如果未定义�?if (!defined('ROOT_PATH')) {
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
        $name = input('name');
        if (empty($name)) {
            return json(['code' => 0, 'msg' => '参数错误']);
        }

        $configValue = Cache::get('config_' . $name);
        if ($configValue) {
            return json(['code' => 200, 'data' => $configValue]);
        }

        $config = \think\facade\Db::name('conf')->where('name', $name)->find();
        if ($config) {
            Cache::set('config_' . $name, $config['value'], 3600);
            return json(['code' => 200, 'data' => $config['value']]);
        }

        return json(['code' => 0, 'msg' => '配置不存�?]);
    }
    
    /**
     * 图片上传
     */
    public function Upload()
    {
        $file = request()->file('file');
        if (!$file) {
            return json(['code' => 400, 'msg' => '没有上传文件']);
        }

        // 获取上传配置
        $config = \app\model\System::where('name', 'upload')->find();
        $config = json_decode($config['value'] ?? '{}', true);
        
        // 验证文件大小
        $maxSize = ($config['max_size'] ?? 10) * 1024 * 1024; // 转换为字�?        if ($file->getSize() > $maxSize) {
            return json(['code' => 400, 'msg' => '文件大小超过限制']);
        }

        // 验证文件类型
        $allowedExt = explode(',', $config['allowed_ext'] ?? 'jpg,jpeg,png,gif,pdf,doc,docx,xls,xlsx');
        $ext = strtolower($file->extension());
        if (!in_array($ext, $allowedExt)) {
            return json(['code' => 400, 'msg' => '不支持的文件类型']);
        }

        try {
            $savename = \think\facade\Filesystem::disk('public')->putFile('uploads', $file, function () use ($file) {
                return md5($file->getPathname() . time()) . '.' . $file->extension();
            });

            $url = '/storage/' . $savename;
            return json(['code' => 200, 'msg' => '上传成功', 'data' => ['url' => $url]]);
        } catch (\Exception $e) {
            return json(['code' => 500, 'msg' => '上传失败: ' . $e->getMessage()]);
        }
    }
    
    /**
     * 获取广告代码
     */
    public function getAdsCode()
    {
        $position = input('position', 'search_result');

        $ad = \app\model\Ads::where('position', $position)
            ->where('is_delete', 0)
            ->find();

        if (!$ad) {
            return json(['code' => 200, 'data' => '']);
        }

        return json(['code' => 200, 'data' => $ad['content']]);
    }
    
    /**
     * 反馈提交
     */
    public function feedback()
    {
        $data = input();
        
        if (empty($data['content'])) {
            return json(['code' => 0, 'msg' => '反馈内容不能为空']);
        }

        $feedbackData = [
            'content' => $data['content'],
            'contact' => $data['contact'] ?? '',
            'ip' => request()->ip(),
            'create_time' => time()
        ];

        $result = \think\facade\Db::name('feedback')->insert($feedbackData);

        if ($result) {
            return json(['code' => 200, 'msg' => '反馈成功']);
        } else {
            return json(['code' => 0, 'msg' => '反馈失败']);
        }
    }
    
    /**
     * 排行�?     */
    public function ranking()
    {
        $type = input('type', 'day'); // day, week, month, all
        $limit = input('limit', 10);

        $where = [];
        $timeWhere = '';

        switch ($type) {
            case 'day':
                $timeWhere = " and FROM_UNIXTIME(create_time, '%Y-%m-%d') = CURDATE()";
                break;
            case 'week':
                $timeWhere = " and YEARWEEK(FROM_UNIXTIME(create_time, '%Y-%m-%d')) = YEARWEEK(NOW())";
                break;
            case 'month':
                $timeWhere = " and DATE_FORMAT(FROM_UNIXTIME(create_time), '%Y-%m') = DATE_FORMAT(NOW(), '%Y-%m')";
                break;
        }

        $list = \think\facade\Db::name('source')
            ->where('is_delete', 0)
            ->whereRaw('1=1' . $timeWhere)
            ->order('views desc')
            ->limit($limit)
            ->select();

        return json(['code' => 200, 'data' => $list]);
    }
    
    /**
     * 网页端全网搜接口
     * mode=user 时，只返回用户自己转存的资源
     * mode=auto 时，自动转存后返回用户自己的链接
     */
    public function Qsearch()
    {
        $title = input('title');
        $mode = input('mode', 'all');
        $list = [];

        $userAgent = Request::header('user-agent');
        $bots = ['Googlebot', 'Bingbot', 'Baiduspider'];
        foreach ($bots as $bot) {
            if (strpos($userAgent, $bot) !== false) {
                return jerr('该接口禁止爬虫访�?);
            }
        }

        if (empty($title)) {
            return jok('临时资源获取成功', $list);
        }
        
        if ($mode === 'user') {
            return $this->getUserResources($title);
        }
        
        if ($mode === 'auto') {
            return $this->searchAndAutoTransfer($title);
        }
        
        // 默认全网搜索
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
        $pdo = new \PDO('mysql:host=127.0.0.1;port=3306;dbname=xinyue_search;charset=utf8mb4', 'root', 'Xinyue@2026!db');
        
        $stmt = $pdo->prepare("
            SELECT source_id, title, my_url, my_code, is_type
            FROM qf_source 
            WHERE is_user = 1 AND is_delete = 0 AND title LIKE ?
            ORDER BY update_time DESC
            LIMIT 30
        ");
        $stmt->execute(['%' . $title . '%']);
        
        $existingResults = [];
        while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
            $existingResults[] = $row;
        }
        
        $diskTypes = ['quark', 'alipan', 'baidu', 'uc', 'thunder'];
        $diskNames = ['夸克网盘', '阿里云盘', '百度网盘', 'UC网盘', '迅雷网盘'];
        
        if (count($existingResults) > 0) {
            $list = [];
            foreach ($existingResults as $row) {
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
        
        // 没有已转存的，同步转�?        set_time_limit(60);
        
        $url = 'http://127.0.0.1/add.php?search=' . urlencode($title);
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $response = curl_exec($ch);
        curl_close($ch);
        
        $data = json_decode($response, true);
        if (!$data || !isset($data['list_path']) || !is_array($data['list_path'])) {
            return jok('未找到相关资�?, []);
        }
        
        $count = 0;
        $list = [];
        foreach ($data['list_path'] as $item) {
            if ($count >= 5) break;
            $diskType = $item['disk_type'] ?? '';
            
            $transferResult = null;
            $isType = 2; // 默认百度
            
            if ($diskType === 'baidu') {
                $transferResult = $this->transferToBaidu($item);
                $isType = 2;
            } elseif ($diskType === 'quark') {
                $transferResult = $this->transferToQuark($item);
                $isType = 0;
            } else {
                continue; // 跳过其他网盘
            }
            
            if ($transferResult && $transferResult['success']) {
                $stmtInsert = $pdo->prepare("
                    INSERT INTO qf_source (title, url, code, is_user, my_url, my_code, is_type, status, create_time, update_time)
                    VALUES (?, ?, ?, 1, ?, ?, ?, 1, ?, ?)
                ");
                $now = time();
                $stmtInsert->execute([
                    $item['title'] ?? '',
                    $item['url'] ?? '',
                    $item['code'] ?? '',
                    $transferResult['share_url'],
                    $transferResult['code'],
                    $isType,
                    $now,
                    $now
                ]);
                
                $diskTypes = ['quark', 'alipan', 'baidu', 'uc', 'thunder'];
                $diskNames = ['夸克网盘', '阿里云盘', '百度网盘', 'UC网盘', '迅雷网盘'];
                $list[] = [
                    'title' => $item['title'] ?? '',
                    'url' => $transferResult['share_url'],
                    'disk_type' => $diskTypes[$isType] ?? 'baidu',
                    'disk_name' => $diskNames[$isType] ?? '百度网盘',
                    'code' => $transferResult['code']
                ];
                $count++;
            }
            
            usleep(500000);
        }
        
        if (empty($list)) {
            return jok('未找到可转存的资�?, []);
        }
        
        return jok('转存成功', $list);
    }
    
    /**
     * 转存到夸克网�?     */
    private function transferToQuark($item)
    {
        $pdo = new \PDO('mysql:host=127.0.0.1;port=3306;dbname=xinyue_search;charset=utf8mb4', 'root', 'Xinyue@2026!db');
        
        // 获取夸克cookie
        $stmt = $pdo->prepare("SELECT conf_value FROM qf_conf WHERE conf_key = 'quark_cookie'");
        $stmt->execute();
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        $cookie = $row ? $row['conf_value'] : '';
        
        // 获取夸克转存目录
        $stmt2 = $pdo->prepare("SELECT conf_value FROM qf_conf WHERE conf_key = 'quark_file'");
        $stmt2->execute();
        $row2 = $stmt2->fetch(\PDO::FETCH_ASSOC);
        $folderName = $row2 ? $row2['conf_value'] : '/';
        
        if (empty($cookie)) {
            return ['success' => false, 'message' => '夸克cookie未配�?];
        }
        
        $url = $item['url'] ?? '';
        $code = $item['code'] ?? '';
        
        // 提取夸克链接�?pwd_id
        if (!preg_match('/pan\.quark\.cn\/s\/([a-zA-Z0-9_-]+)/', $url, $matches)) {
            return ['success' => false, 'message' => '链接格式不正�?];
        }
        $pwdId = $matches[1];
        
        // 初始化夸克转�?        $quark = new QuarkPan(['quark_cookie' => $cookie]);
        
        // 执行转存
        $result = $quark->transfer($pwdId);
        
        if (isset($result['code']) && $result['code'] !== 200) {
            return ['success' => false, 'message' => $result['message'] ?? '转存失败'];
        }
        
        // 获取分享链接
        $shareUrl = $result['data']['share_url'] ?? '';
        $stoken = $result['data']['stoken'] ?? '';
        
        if (empty($shareUrl)) {
            return ['success' => false, 'message' => '获取分享链接失败'];
        }
        
        return [
            'success' => true,
            'share_url' => $shareUrl,
            'code' => ''
        ];
    }
                    'disk_type' => 'baidu',
                    'disk_name' => '百度网盘',
                    'code' => $transferResult['code']
                ];
                $count++;
     * 转存到百度网�?     */
    private function transferToBaidu($item)
    {
        $pdo = new \PDO('mysql:host=127.0.0.1;port=3306;dbname=xinyue_search;charset=utf8mb4', 'root', 'Xinyue@2026!db');
        $stmt = $pdo->prepare("SELECT conf_value FROM qf_conf WHERE conf_key = 'baidu_cookie'");
        $stmt->execute();
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        $cookie = $row ? $row['conf_value'] : '';
        
        $stmt2 = $pdo->prepare("SELECT conf_value FROM qf_conf WHERE conf_key = 'baidu_file'");
        $stmt2->execute();
        $row2 = $stmt2->fetch(\PDO::FETCH_ASSOC);
        $folderName = $row2 ? $row2['conf_value'] : '/';
        
        if (empty($cookie)) {
            return ['success' => false, 'message' => '百度cookie未配�?];
        }
        
        $url = $item['url'] ?? '';
        $code = $item['code'] ?? '';
        
        if (!preg_match('/pan\.baidu\.com\/s\/([a-zA-Z0-9_-]+)/', $url, $matches)) {
            return ['success' => false, 'message' => '链接格式不正�?];
        }
        $pwdId = $matches[1];
        
        $network = new BaiduWork($cookie);
        $bdstoken = $network->getBdstoken();
        if (is_numeric($bdstoken)) {
            return ['success' => false, 'message' => $network->getErrorMessage($bdstoken)];
        }
        $network->setBdstoken($bdstoken);
        
        $linkUrl = 'https://pan.baidu.com/s/' . $pwdId;
        
        if (!empty($code)) {
            $randsk = $network->verifyPassCode($linkUrl, $code);
            if (is_numeric($randsk)) {
                return ['success' => false, 'message' => $network->getErrorMessage($randsk)];
            }
            $network->updateBdclnd($randsk);
        }
        
        $transferParams = $network->getTransferParams($linkUrl);
        if (is_numeric($transferParams)) {
            return ['success' => false, 'message' => $network->getErrorMessage($transferParams)];
        }
        
        list($shareId, $userId, $fsIds, $fileNames, $isDirs) = $transferParams;
        
        $dirList = $network->getDirList($folderName);
        if (is_numeric($dirList)) {
            $createResult = $network->createDir($folderName);
            if ($createResult !== 0) {
                return ['success' => false, 'message' => $network->getErrorMessage($createResult)];
            }
        }
        
        $transferResult = $network->transferFile([$shareId, $userId, $fsIds], $folderName);
        if ($transferResult !== 0) {
            return ['success' => false, 'message' => $network->getErrorMessage($transferResult)];
        }
        
        $dirList = $network->getDirList('/' . $folderName);
        $fsIdList = [];
        if (!is_numeric($dirList)) {
            foreach ($dirList as $file) {
                if (in_array($file['server_filename'], $fileNames)) {
                    $fsIdList[] = $file['fs_id'];
                }
            }
        }
        if (empty($fsIdList)) {
            $fsIdList = $fsIds;
        }
        
        if (empty($fsIdList)) {
            return ['success' => false, 'message' => '找不到转存的文件'];
        }
        
        $shareCode = '6666';
        $shareLink = $network->createShare(implode(',', $fsIdList), 0, $shareCode);
        
        if (is_numeric($shareLink)) {
            return ['success' => false, 'message' => $network->getErrorMessage($shareLink)];
        }
        
        $shareLink = $shareLink . '?pwd=' . $shareCode;
        
        return [
            'success' => true,
            'share_url' => $shareLink,
            'code' => $shareCode
        ];
    }

}
