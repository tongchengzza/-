<?php
namespace app\api\controller;

/**
 * 直接搜索接口 - 调用 all_search 进行转存搜索
 */
class DirectSearch extends QfShop
{
    /**
     * 搜索网盘资源
     * mode=user 时，只返回用户自己转存的资源
     */
    public function search()
    {
        $title = input('title', '');
        $mode = input('mode', 'all');  // mode=user 时只显示转存资源
        
        if (empty($title)) {
            return jok('请输入搜索词', []);
        }
        
        // mode=user 时，只返回用户转存的资源
        if ($mode === 'user') {
            return $this->getUserResources($title);
        }
        
        // 调用 all_search 进行转存搜索（会使用 is_quan_zc 配置转存）
        $otherController = app(\app\api\controller\Other::class);
        return $otherController->all_search($title);
    }
    
    /**
     * 获取用户自己转存的资源
     */
    private function getUserResources($title)
    {
        $pdo = new \PDO('mysql:host=127.0.0.1;port=3306;dbname=xinyue_search;charset=utf8mb4', 'root', 'Xinyue@2026!db');
        
        // 模糊搜索标题
        $stmt = $pdo->prepare("
            SELECT source_id, title, my_url, my_code, is_type
            FROM qf_source 
            WHERE is_user = 1 AND is_delete = 0 AND title LIKE ?
            ORDER BY update_time DESC
            LIMIT 50
        ");
        $stmt->execute(['%' . $title . '%']);
        
        $results = [];
        $diskTypes = ['quark', 'alipan', 'baidu', 'uc', 'thunder'];
        $diskNames = ['夸克网盘', '阿里云盘', '百度网盘', 'UC网盘', '迅雷网盘'];
        
        while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
            $isType = intval($row['is_type']);
            $results[] = [
                'title' => $row['title'],
                'url' => $row['my_url'],  // 返回用户自己的分享链接
                'code' => $row['my_code'],
                'disk_type' => $diskTypes[$isType] ?? 'baidu',
                'disk_name' => $diskNames[$isType] ?? '百度网盘',
            ];
        }
        
        return jok('获取成功', $results);
    }
}
