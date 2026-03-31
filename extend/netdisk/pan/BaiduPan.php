<?php

namespace netdisk\pan;

class BaiduPan extends BasePan
{

    public function getFiles($pdir_fid = 0)
    {
        if ($pdir_fid === 0) {
            $pdir_fid = '/';
        }
        $cookie = Config('qfshop.baidu_cookie');
        $network = new \netdisk\pan\BaiduWork($cookie);

        $res = $network->getDirList($pdir_fid);
        // 如果返回的是错误码，说明目录不存在，需要创建
        if (is_numeric($res)) {
            return jerr2($network->getErrorMessage($res));
        }

        return jok2('获取成功', $res);
    }

    public function transfer($pwd_id)
    {
        $cookie = Config('qfshop.baidu_cookie');
        $network = new \netdisk\pan\BaiduWork($cookie);

        $bdstoken = $network->getBdstoken();
        $network->setBdstoken($bdstoken);

        $urlParts = parse_url($this->url);
        $linkUrl = $urlParts['scheme'] . '://' . $urlParts['host'] . $urlParts['path']; // 分享链接
        $passCode = $this->code; // 4位提取码


        // 先判断是否有提取码
        if (!empty($passCode)) {
            // 验证提取码
            $randsk = $network->verifyPassCode($linkUrl, $passCode);
            if (is_numeric($randsk)) {
                return jerr2($network->getErrorMessage($randsk));
            }
            // 验证成功，更新 cookie
            $network->updateBdclnd($randsk);
        }

        // 获取转存参数
        $transferParams = $network->getTransferParams($linkUrl);
        if (is_numeric($transferParams)) {
            return jerr2($network->getErrorMessage($transferParams));
        }

        // 解析返回的参数
        list($shareId, $userId, $fsIds, $fileNames, $isDirs) = $transferParams;

        if ($this->isType == 1) {
            $urls['title'] = $fileNames[0];
            $urls['share_url'] = $this->url;
            return jok2('检验成功', $urls);
        }

        $folderName = Config('qfshop.baidu_file'); //默认存储路径
        if ($this->expired_type == 2) {
            $folderName = Config('qfshop.baidu_file_time'); //临时资源路径
        }

        if (empty($folderName)) {
            $folderName = '/默认转存文件';  // 未设置时默认目录
        }

        // 初始化广告检测变量（在函数级别，避免跳过正常流程时未定义）
        $allFilesAreAds = true;
        $adFilePaths = [];

        // 检查目录名是否包含非法字符
        $invalidChars = ['<', '>', '|', '*', '?', '\\', ':'];
        foreach ($invalidChars as $char) {
            if (strpos($folderName, $char) !== false) {
                return jerr2('转存目录名有非法字符，不能包含：< > | * ? \\ :');
            }
        }

        // 先检查目录是否存在，不存在再创建
        $dirList = $network->getDirList($folderName);
        // 如果返回的是错误码，说明目录不存在，需要创建
        if (is_numeric($dirList)) {
            $createResult = $network->createDir($folderName);
            if ($createResult !== 0) {
                return jerr2($network->getErrorMessage($createResult));
            }
        }

        // 执行文件转存（使用批量转存，避免超过百度限制）
        $transferResult = $network->batchTransferFile([$shareId, $userId, $fsIds], $folderName, 10);
        
        // 标记是否是从"文件已存在"恢复的（文件已在网盘中，被重命名了）
        $restoredFromExists = false;
        $adFilePaths = []; // 用于存储包含广告的文件路径（如果跳过正常流程则在此初始化）
        
        if ($transferResult['errno'] !== 0) {
            // 检查是否是"文件已存在"错误（文件已在用户网盘中，被重命名了）
            $msg = $transferResult['message'] ?? '';
            if (strpos($msg, '文件已存在') !== false || strpos($msg, 'already') !== false) {
                // 文件已存在，搜索目标文件夹找到被重命名的文件
                $dirList = $network->getDirList('/' . $folderName);
                if (!is_numeric($dirList) && !empty($dirList)) {
                    // 找到所有匹配的文件（可能有重命名）
                    foreach ($dirList as $file) {
                        foreach ($fileNames as $originalName) {
                            // 检查文件名是否匹配（原名或原名+数字后缀）
                            $baseName = pathinfo($originalName, PATHINFO_FILENAME);
                            $ext = pathinfo($originalName, PATHINFO_EXTENSION);
                            $serverName = $file['server_filename'];
                            $serverBase = pathinfo($serverName, PATHINFO_FILENAME);
                            $serverExt = pathinfo($serverName, PATHINFO_EXTENSION);
                            
                            if ($serverExt === $ext && (
                                $serverBase === $baseName || 
                                preg_match('/^' . preg_quote($baseName, '/') . rtrim(' \(\d+\)$/', '/') . '$/', $serverBase)
                            )) {
                                $targetFiles[] = $file;
                                $fsIdList[] = $file['fs_id'];
                                $filePaths[] = '/' . $folderName . '/' . $serverName;
                            }
                        }
                    }
                }
                if (empty($targetFiles)) {
                    // 找不到匹配文件，尝试直接使用原文件名搜索
                    foreach ($dirList as $file) {
                        $targetFiles[] = $file;
                        $fsIdList[] = $file['fs_id'];
                        $filePaths[] = '/' . $folderName . '/' . $file['server_filename'];
                    }
                }
                if (!empty($targetFiles)) {
                    // 找到文件了，继续后续流程
                    $restoredFromExists = true;
                    $allFilesAreAds = false; // 已存在的文件不按广告处理
                    $transferResult = ['errno' => 0];
                }
            }
            if ($transferResult['errno'] !== 0) {
                return jerr2($transferResult['message'] ?? $network->getErrorMessage($transferResult['errno']));
            }
        }

        // 如果不是从"文件已存在"恢复的，才执行正常的文件查找流程
        if (!$restoredFromExists) {
            // 转存成功后，获取目录中的文件列表
            $dirList = $network->getDirList('/' . $folderName);
            if (is_numeric($dirList)) {
                return jerr2($network->getErrorMessage($dirList));
            }

            // 找到刚刚转存的所有文件
            $targetFiles = [];
            $fsIdList = [];
            $filePaths = [];
            $adFilePaths = []; // 用于存储包含广告的文件路径
            $allFilesAreAds = true; // 假设所有文件都是广告

            foreach ($dirList as $file) {
                if (in_array($file['server_filename'], $fileNames)) {
                    $targetFiles[] = $file;
                    $fsIdList[] = $file['fs_id'];
                    $filePath = '/' . $folderName . '/' . $file['server_filename'];
                    $filePaths[] = $filePath;

                    // 检查文件名是否包含广告内容
                    $containsAd = $this->containsAdKeywords($file['server_filename']);

                    // 如果是目录，需要检查目录内的文件
                    if ($file['isdir'] == 1) {
                        // 获取子目录内容
                        $subDirList = $network->getDirList($filePath);
                        if (!is_numeric($subDirList)) {
                            foreach ($subDirList as $subFile) {
                                // 检查子文件是否包含广告关键词
                                if ($this->containsAdKeywords($subFile['server_filename'])) {
                                    // 将包含广告的子文件添加到待删除列表
                                    $adFilePaths[] = $filePath . '/' . $subFile['server_filename'];
                                } else {
                                    // 只要有一个文件不是广告，就将标志设为false
                                    $allFilesAreAds = false;
                                }
                            }
                        }
                    } else {
                        // 如果是文件，直接判断
                        if ($containsAd) {
                            $adFilePaths[] = $filePath;
                        } else {
                            $allFilesAreAds = false;
                        }
                    }
                }
            }

            if (empty($targetFiles)) {
                return jerr2('分享失败，找不到刚转存的文件');
            }
        }

        // 如果所有文件都是广告，删除整个转存的内容
        if ($allFilesAreAds && !empty($targetFiles)) {
            // 删除所有转存的文件
            $deleteResult = $network->batchDeleteFiles($filePaths);
            if ($deleteResult['errno'] === 0) {
                return jerr2('资源内容为空或所有转存的文件都包含广告内容，已全部删除');
            } else {
                // return jerr2('删除广告文件失败');
            }
        }

        // 如果只有部分文件是广告，只删除广告文件
        if (!empty($adFilePaths)) {
            $deleteResult = $network->batchDeleteFiles($adFilePaths);
            // 删除后更新文件列表
            if ($deleteResult['errno'] === 0) {
                // 从fsIdList和filePaths中移除已删除的广告文件
                foreach ($adFilePaths as $adPath) {
                    $key = array_search($adPath, $filePaths);
                    if ($key !== false) {
                        unset($filePaths[$key]);
                        unset($fsIdList[$key]);
                    }
                }
                // 重新索引数组
                $filePaths = array_values($filePaths);
                $fsIdList = array_values($fsIdList);
            }
        }

        // 如果删除广告后没有文件了，返回提示
        if (empty($fsIdList)) {
            return jerr2('资源内容为空或所有转存的文件都包含广告内容，已全部删除');
        }

        // 创建分享
        $expiry = 0; // 0为永久
        // $password = substr(str_shuffle('abcdefghijklmnopqrstuvwxyz'), 0, 4); // 随机4位提取码
        $password = '6666'; // 随机4位提取码
        $shareLink = $network->createShare(implode(',', $fsIdList), $expiry, $password);

        if (is_numeric($shareLink)) {
            return jerr2($network->getErrorMessage($shareLink));
        }

        if (!empty($password)) {
            $shareLink = $shareLink . '?pwd=' . $password;
        }
        // 转存成功
        return jok2("文件转存成功", [
            'title' => $fileNames[0],
            'share_url' => $shareLink,
            'fid' => $filePaths,
            'code' => $password,
        ]);
    }


    /**
     * 检查文件名是否包含广告关键词
     * @param string $filename 文件名
     * @return bool 是否包含广告关键词
     */
    private function containsAdKeywords($filename)
    {
        $banned = Config('qfshop.quark_banned') ?? ''; // 如果出现这些字样就删除

        // 广告关键词列表
        $adKeywords = [];
        if (!empty($banned)) {
            $adKeywords = array_map('trim', explode(',', $banned));
        }

        // 转为小写进行比较
        $lowercaseFilename = mb_strtolower($filename);

        foreach ($adKeywords as $keyword) {
            if (mb_strpos($lowercaseFilename, mb_strtolower($keyword)) !== false) {
                return true;
            }
        }

        return false;
    }

    /**
     * 删除指定资源
     * 
     * @return void
     */
    public function deletepdirFid($filePaths)
    {
        $cookie = Config('qfshop.baidu_cookie');
        $network = new \netdisk\pan\BaiduWork($cookie);

        $bdstoken = $network->getBdstoken();
        $network->setBdstoken($bdstoken);

        // 调用批量删除方法
        $result = $network->batchDeleteFiles($filePaths);
        return $result;
    }

    /**
     * 自动清理百度网盘转存文件夹
     * 当空间达到4000GB时，自动删除最老的文件以释放2000GB空间
     * 
     * @param string $folderName 文件夹名称，默认使用临时转存文件夹。传入"/"表示清理根目录
     * @param int $thresholdGB 触发清理的阈值（GB），默认4000
     * @param int $targetFreeGB 需要释放的空间（GB），默认2000
     * @param bool $dryRun 试运行模式，只查看不删除
     * @return array 清理结果
     */
    public function autoCleanup($folderName = null, $thresholdGB = 4000, $targetFreeGB = 2000, $dryRun = false)
    {
        // 从数据库读取cookie
        $cookie = \think\facade\Db::query("SELECT conf_value FROM qf_conf WHERE conf_key='baidu_cookie'");
        $cookie = $cookie[0]['conf_value'] ?? '';
        if (empty($cookie)) {
            return ['success' => false, 'message' => '百度cookie未配置'];
        }
        
        $network = new \netdisk\pan\BaiduWork($cookie);

        $bdstoken = $network->getBdstoken();
        $network->setBdstoken($bdstoken);

        // 使用指定文件夹或默认临时转存文件夹
        if ($folderName === null) {
            $folderResult = \think\facade\Db::query("SELECT conf_value FROM qf_conf WHERE conf_key='baidu_file_time'");
            $folderName = $folderResult[0]['conf_value'] ?? '';
            if (empty($folderName)) {
                $folderName = '/'; // 使用根目录
            }
        }

        // 获取文件夹列表
        $dirList = $network->getDirList($folderName);
        
        // 如果是错误码，说明目录不存在
        if (is_numeric($dirList)) {
            // 尝试使用根目录
            $dirList = $network->getDirList('/');
            if (is_numeric($dirList)) {
                return [
                    'success' => false,
                    'message' => '目录不存在或无法访问（也尝试了根目录）',
                    'errno' => $dirList
                ];
            }
            $folderName = '/'; // 使用根目录
        }

        if (empty($dirList)) {
            return [
                'success' => true,
                'message' => '目录为空，无需清理',
                'deleted_count' => 0,
                'freed_size' => 0
            ];
        }

        // 计算总大小
        $totalSize = 0;
        foreach ($dirList as $file) {
            $totalSize += $file['size'] ?? 0;
        }

        $totalSizeGB = $totalSize / (1024 * 1024 * 1024);

        // 如果没达到阈值，不清理
        if ($totalSizeGB < $thresholdGB) {
            return [
                'success' => true,
                'message' => "当前大小 {$totalSizeGB}GB，未达到 {$thresholdGB}GB 阈值，无需清理",
                'current_size_gb' => round($totalSizeGB, 2),
                'threshold_gb' => $thresholdGB,
                'deleted_count' => 0,
                'freed_size' => 0
            ];
        }

        // 按时间排序（最老的在前），获取文件列表
        // 使用 server_filename 中的日期信息排序，或者使用 updated_at
        usort($dirList, function($a, $b) {
            $timeA = $a['updated_at'] ?? $a['server_ctime'] ?? 0;
            $timeB = $b['updated_at'] ?? $b['server_ctime'] ?? 0;
            return $timeA - $timeB; // 升序，最老的在前
        });

        // 计算需要释放的空间
        $targetFreeSize = $targetFreeGB * 1024 * 1024 * 1024;
        $currentFreeSize = 0;
        $deletedFiles = [];
        $deletedCount = 0;
        $wouldDeleteFiles = [];

        // 试运行模式：只计算不删除
        if ($dryRun) {
            foreach ($dirList as $file) {
                if ($currentFreeSize >= $targetFreeSize) {
                    break;
                }
                $fileSize = $file['size'] ?? 0;
                $currentFreeSize += $fileSize;
                $wouldDeleteFiles[] = [
                    'name' => $file['server_filename'],
                    'size_mb' => round($fileSize / (1024 * 1024), 2),
                    'isdir' => $file['isdir'] == 1
                ];
                $deletedCount++;
            }
            $freedSizeGB = $currentFreeSize / (1024 * 1024 * 1024);
            return [
                'success' => true,
                'message' => "试运行模式：将会删除 {$deletedCount} 个文件，预计释放 " . round($freedSizeGB, 2) . "GB 空间",
                'dry_run' => true,
                'would_delete_count' => $deletedCount,
                'would_free_size_gb' => round($freedSizeGB, 2),
                'would_delete_files' => array_slice($wouldDeleteFiles, 0, 50)
            ];
        }

        // 实际删除
        foreach ($dirList as $file) {
            if ($currentFreeSize >= $targetFreeSize) {
                break;
            }

            $fileSize = $file['size'] ?? 0;
            $filePath = '/' . $folderName . '/' . $file['server_filename'];
            $filePath = rtrim($filePath, '/');

            // 如果是目录，需要递归处理
            if ($file['isdir'] == 1) {
                // 递归删除目录内容
                $subDeleted = $this->deleteRecursive($network, $filePath);
                if ($subDeleted > 0) {
                    $currentFreeSize += $subDeleted;
                    $deletedCount++;
                }
            } else {
                // 删除单个文件
                $result = $network->deleteFile($filePath);
                if ($result === 0 || $result === '0') {
                    $currentFreeSize += $fileSize;
                    $deletedCount++;
                    $deletedFiles[] = $file['server_filename'];
                }
            }
        }

        $freedSizeGB = $currentFreeSize / (1024 * 1024 * 1024);

        return [
            'success' => true,
            'message' => "清理完成，删除了 {$deletedCount} 个文件，释放了 " . round($freedSizeGB, 2) . "GB 空间",
            'deleted_count' => $deletedCount,
            'freed_size_gb' => round($freedSizeGB, 2),
            'deleted_files' => array_slice($deletedFiles, 0, 100) // 最多返回100个文件名
        ];
    }

    /**
     * 递归删除目录
     * @param BaiduWork $network
     * @param string $dirPath
     * @return int 删除的文件总大小
     */
    private function deleteRecursive($network, $dirPath)
    {
        $totalSize = 0;
        
        // 获取子目录内容
        $subList = $network->getDirList($dirPath);
        if (is_numeric($subList)) {
            return 0;
        }

        foreach ($subList as $file) {
            $filePath = $dirPath . '/' . $file['server_filename'];
            
            if ($file['isdir'] == 1) {
                $totalSize += $this->deleteRecursive($network, $filePath);
            } else {
                $result = $network->deleteFile($filePath);
                if ($result === 0 || $result === '0') {
                    $totalSize += $file['size'] ?? 0;
                }
            }
        }

        // 最后删除空目录本身
        $network->deleteFile($dirPath);
        
        return $totalSize;
    }
}
