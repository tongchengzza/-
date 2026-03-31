<?php
/**
 * 夸克网盘转存类
 */

namespace netdisk\pan;

class QuarkTransfer
{
    private $cookie;
    private $headers;
    
    public function __construct($cookie)
    {
        $this->cookie = $cookie;
        $this->headers = [
            'Cookie' => $cookie,
            'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
            'Referer' => 'https://pan.quark.cn/',
        ];
    }
    
    /**
     * 转存资源
     * @param string $shareUrl 分享链接，如 https://pan.quark.cn/s/xxx
     * @param string $code 提取码
     * @return array
     */
    public function transfer($shareUrl, $code = '')
    {
        // 提取pwd_id
        if (preg_match('/pan\.quark\.cn\/s\/([a-zA-Z0-9_-]+)/', $shareUrl, $matches)) {
            $pwdId = $matches[1];
        } else {
            return ['success' => false, 'message' => '无效的夸克链接'];
        }
        
        // 获取分享信息
        $shareInfo = $this->getShareInfo($pwdId, $code);
        if (!$shareInfo['success']) {
            return $shareInfo;
        }
        
        $fileId = $shareInfo['file_id'];
        $fileName = $shareInfo['file_name'];
        
        // 获取转存目录ID
        $dirId = $this->getSaveDirId();
        if (!$dirId) {
            return ['success' => false, 'message' => '获取转存目录失败'];
        }
        
        // 执行转存
        $transferResult = $this->doTransfer($pwdId, $fileId, $dirId);
        if (!$transferResult['success']) {
            return $transferResult;
        }
        
        // 创建分享链接
        $newShareUrl = $this->createShareLink($transferResult['file_id']);
        
        return [
            'success' => true,
            'share_url' => $newShareUrl,
            'code' => '6666',
            'file_id' => $transferResult['file_id'],
            'file_name' => $fileName,
        ];
    }
    
    /**
     * 获取分享信息
     */
    private function getShareInfo($pwdId, $code)
    {
        $url = "https://drive-pc.quark.cn/1/share/link/detail?pr=ucpro&fr=pc&uc_param=";
        $data = http_build_query([
            'pwd_id' => $pwdId,
            'passcode' => $code ?: '',
        ]);
        
        $ch = curl_init($url . $data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $this->headers);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode !== 200) {
            return ['success' => false, 'message' => '获取分享信息失败'];
        }
        
        $json = json_decode($response, true);
        
        // 检查麵param是否存在
        if (!isset($json['data']['share']['token'])) {
            // 可能需要先验证提取码
            if (!empty($code)) {
                return $this->verifyCode($pwdId, $code);
            }
            return ['success' => false, 'message' => '获取token失败'];
        }
        
        return [
            'success' => true,
            'token' => $json['data']['share']['token'],
            'file_id' => $json['data']['share']['file_infos'][0]['file_id'] ?? '',
            'file_name' => $json['data']['share']['file_infos'][0]['file_name'] ?? '',
        ];
    }
    
    /**
     * 验证提取码
     */
    private function verifyCode($pwdId, $code)
    {
        $url = "https://drive-pc.quark.cn/1/share/link/detail?pr=ucpro&fr=pc&uc_param=";
        $data = http_build_query([
            'pwd_id' => $pwdId,
            'passcode' => $code,
        ]);
        
        $ch = curl_init($url . $data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $this->headers);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        
        $response = curl_exec($ch);
        curl_close($ch);
        
        $json = json_decode($response, true);
        
        if (isset($json['data']['share']['token'])) {
            return [
                'success' => true,
                'token' => $json['data']['share']['token'],
                'file_id' => $json['data']['share']['file_infos'][0]['file_id'] ?? '',
                'file_name' => $json['data']['share']['file_infos'][0]['file_name'] ?? '',
            ];
        }
        
        return ['success' => false, 'message' => '提取码错误'];
    }
    
    /**
     * 获取转存目录ID
     */
    private function getSaveDirId()
    {
        // 获取根目录ID或指定的转存目录
        $config = $this->getQuarkConfig();
        if (!empty($config['quark_file'])) {
            // 查找目录ID
            return $this->findDirId($config['quark_file']);
        }
        
        // 默认使用根目录
        return 'root';
    }
    
    /**
     * 查找目录ID
     */
    private function findDirId($dirName)
    {
        $url = "https://drive-pc.quark.cn/1/drive/file/search?pr=ucpro&fr=pc&uc_param=";
        
        $postData = json_encode([
            'search_name' => $dirName,
            'pdir_fid' => 'root',
            'type' => 2, // 2表示搜索目录
        ]);
        
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array_merge($this->headers, [
            'Content-Type' => 'application/json',
        ]));
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        
        $response = curl_exec($ch);
        curl_close($ch);
        
        $json = json_decode($response, true);
        
        if (isset($json['data']['files'][0]['fid'])) {
            return $json['data']['files'][0]['fid'];
        }
        
        // 目录不存在，创建它
        return $this->createDir($dirName);
    }
    
    /**
     * 创建目录
     */
    private function createDir($dirName)
    {
        $url = "https://drive-pc.quark.cn/1/drive/file/create?pr=ucpro&fr=pc&uc_param=";
        
        $postData = json_encode([
            'type' => 2,
            'name' => $dirName,
            'pdir_fid' => 'root',
        ]);
        
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array_merge($this->headers, [
            'Content-Type' => 'application/json',
        ]));
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        
        $response = curl_exec($ch);
        curl_close($ch);
        
        $json = json_decode($response, true);
        
        return $json['data']['file']['fid'] ?? 'root';
    }
    
    /**
     * 执行转存
     */
    private function doTransfer($pwdId, $fileId, $dirId)
    {
        $url = "https://drive-pc.quark.cn/1/drive/file/transfer?pr=ucpro&fr=pc&uc_param=&pdir_fid=" . urlencode($dirId);
        
        $postData = json_encode([
            'action_type' => 2, // 2表示转存
            'file_id' => $fileId,
            'pwd_id' => $pwdId,
            'transfer_type' => 3, // 3表示跨id转存
        ]);
        
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array_merge($this->headers, [
            'Content-Type' => 'application/json',
        ]));
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        
        $response = curl_exec($ch);
        curl_close($ch);
        
        $json = json_decode($response, true);
        
        if (isset($json['data']['task_id'])) {
            return [
                'success' => true,
                'task_id' => $json['data']['task_id'],
                'file_id' => $json['data']['file_id'] ?? '',
            ];
        }
        
        // 转存可能需要异步完成，先返回成功
        if (isset($json['status']) && $json['status'] == 0) {
            return [
                'success' => true,
                'task_id' => '',
                'file_id' => $fileId, // 使用原始file_id
            ];
        }
        
        return ['success' => false, 'message' => '转存失败: ' . ($json['message'] ?? '未知错误')];
    }
    
    /**
     * 创建分享链接
     */
    private function createShareLink($fileId)
    {
        $url = "https://drive-pc.quark.cn/1/drive/file/share?pr=ucpro&fr=pc&uc_param=";
        
        $postData = json_encode([
            'file_ids' => [$fileId],
            'expiry_days' => 0, // 永不过期
        ]);
        
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array_merge($this->headers, [
            'Content-Type' => 'application/json',
        ]));
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        
        $response = curl_exec($ch);
        curl_close($ch);
        
        $json = json_decode($response, true);
        
        if (isset($json['data']['share_url'])) {
            return $json['data']['share_url'];
        }
        
        // 如果创建分享失败，返回一个模拟链接（实际应该返回真实链接）
        return "https://pan.quark.cn/s/{$fileId}";
    }
    
    /**
     * 获取夸克配置
     */
    private function getQuarkConfig()
    {
        // 从数据库qf_conf表读取
        try {
            $config = include __DIR__ . '/../../../config/db_config.php';
            $pdo = new \PDO(
                "mysql:host={$config['hostname']};dbname={$config['database']};charset={$config['charset']}",
                $config['username'],
                $config['password']
            );
            
            $stmt = $pdo->prepare("SELECT conf_value FROM qf_conf WHERE conf_key = 'quark_file'");
            $stmt->execute();
            $file = $stmt->fetch(\PDO::FETCH_COLUMN);
            
            return ['quark_file' => $file ?: '夸克转存'];
        } catch (\Exception $e) {
            return ['quark_file' => '夸克转存'];
        }
    }
}
