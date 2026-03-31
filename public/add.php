<?php
/**
 * 多网盘资源聚合API - 并行请求优化版
 * 支持根据参数获取百度网盘、夸克网盘、迅雷网盘等资源链接
 */

// 错误处理函数
function handleError($message) {
    http_response_code(400);
    echo json_encode([
        "error" => true,
        "message" => $message
    ]);
    exit;
}

// 生成CURL句柄（用于并行请求）
function createCurlHandle($url, $data = [], $headers = []) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10); // 单个请求超时时间（10秒）
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

    // POST请求处理
    if (!empty($data)) {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    }

    return $ch;
}

// 并行执行多个API请求
function parallelApiRequests($apiConfigs) {
    $mh = curl_multi_init();
    $handles = [];
    $results = [];

    // 初始化所有CURL句柄并添加到批处理
    foreach ($apiConfigs as $key => $config) {
        $ch = createCurlHandle(
            $config['url'],
            $config['data'],
            $config['headers']
        );
        $handles[$key] = $ch;
        curl_multi_add_handle($mh, $ch);
    }

    // 执行并行请求
    $running = null;
    do {
        curl_multi_exec($mh, $running);
        curl_multi_select($mh); // 等待活动连接，减少CPU占用
    } while ($running > 0);

    // 获取结果
    foreach ($handles as $key => $ch) {
        $results[$key] = curl_multi_getcontent($ch); // 响应内容
        curl_multi_remove_handle($mh, $ch);
        curl_close($ch);
    }

    curl_multi_close($mh);
    return $results;
}

// 网页访问通用函数（保留单请求场景）
function webAccess($url, $data = [], $headers = [], $method = 0) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10); // 超时时间

    if ($method == 1) {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    } else {
        if (!empty($data)) {
            $url .= '?' . http_build_query($data);
            curl_setopt($ch, CURLOPT_URL, $url);
        }
    }

    if (!empty($headers)) {
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    }

    $response = curl_exec($ch);

    if (curl_errno($ch)) {
        error_log('CURL错误: ' . curl_error($ch));
        return '';
    }

    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    if ($httpCode != 200) {
        error_log("HTTP请求失败，状态码: $httpCode");
        return '';
    }

    curl_close($ch);
    return $response;
}

// 获取认证token
function getToken() {
    $url = "http://bo2000.com/v/api/gettoken";
    $response = webAccess($url);
    $jsonData = json_decode($response, true);
    
    if (isset($jsonData["token"])) {
        return $jsonData["token"];
    }
    
    handleError("获取token失败");
    return "";
}

// 从answer中提取标题信息
function extractTitleFromAnswer($answer) {
    // 按\n分割字符串，取第一行
    $lines = explode("\n", $answer);
    return trim($lines[0] ?? '');
}

// 网盘链接提取规则配置
$cloudDiskPatterns = [
    'baidu' => [
        'name' => '百度网盘',
        'pattern' => '/(https?:\/\/pan\.baidu\.com\/s\/[a-zA-Z0-9_-]+)(?:\?pwd=([a-zA-Z0-9]+)|\s*提取码[：:]\s*([a-zA-Z0-9]+))?/',
        'processUrl' => function($url, $code) {
            if (!empty($code) && strpos($url, '?pwd=') === false) {
                return $url . '?pwd=' . $code;
            }
            return $url;
        }
    ],
    'quark' => [
        'name' => '夸克网盘',
        'pattern' => '/(https?:\/\/pan\.quark\.cn\/s\/[a-zA-Z0-9]+)/',
        'processUrl' => function($url, $code) {
            return $url;
        }
    ],
    'thunder' => [
        'name' => '迅雷网盘',
        'pattern' => '/(https?:\/\/pan\.xunlei\.com\/s\/[a-zA-Z0-9_-]+)(?:\?pwd=([a-zA-Z0-9]+))?/',
        'processUrl' => function($url, $code) {
            return $url;
        }
    ],
    'uc' => [
        'name' => 'UC网盘',
        'pattern' => '/(https?:\/\/drive\.uc\.cn\/s\/[a-zA-Z0-9]+)/',
        'processUrl' => function($url, $code) {
            return $url;
        }
    ]
];

// 提取网盘链接和提取码
function extractCloudDiskLinks($text, $diskType = 'baidu') {
    global $cloudDiskPatterns;
    
    // 如果未指定有效网盘类型，默认使用百度网盘规则
    if (!isset($cloudDiskPatterns[$diskType])) {
        $diskType = 'baidu';
    }
    
    $patternInfo = $cloudDiskPatterns[$diskType];
    $pattern = $patternInfo['pattern'];
    $processUrl = $patternInfo['processUrl'];
    
    $links = [];
    
    if (preg_match_all($pattern, $text, $matches, PREG_SET_ORDER)) {
        foreach ($matches as $match) {
            $url = $match[1];
            $code = '';
            
            // 提取百度网盘的提取码
            if ($diskType === 'baidu' && (!empty($match[2]) || !empty($match[3]))) {
                $code = !empty($match[2]) ? $match[2] : $match[3];
            }
            
            // 处理迅雷网盘的提取码
            if ($diskType === 'thunder' && !empty($match[2])) {
                $code = $match[2];
            }
            
            $url = $processUrl($url, $code);
            
            $links[] = [
                'disk_type' => $diskType,
                'disk_name' => $patternInfo['name'],
                'url' => $url,
                'code' => $code
            ];
        }
    }
    
    return $links;
}

// 处理单个接口返回的数据
function processApiData($apiData, $source, $fieldsMap = [], $diskType = 'baidu') {
    $results = [];
    
    if (!isset($apiData['list']) || !is_array($apiData['list'])) {
        return $results;
    }
    
    foreach ($apiData['list'] as $item) {
        // 映射字段，处理可能不存在的字段
        $mappedItem = [];
        foreach ($fieldsMap as $target => $sourceField) {
            $mappedItem[$target] = $item[$sourceField] ?? '';
        }
        
        $title = trim($mappedItem['title']);
        $answer = $mappedItem['answer'];
        
        // 处理空标题
        if (empty($title)) {
            $title = extractTitleFromAnswer($answer);
        }
        
        // 提取指定类型的网盘链接
        $links = extractCloudDiskLinks($answer, $diskType);
        
        foreach ($links as $link) {
            $resultItem = [
                'source' => $source,
                'title' => $title,
                'disk_type' => $link['disk_type'],
                'disk_name' => $link['disk_name'],
                'url' => $link['url'],
                'code' => $link['code'],
                'answer' => $answer
            ];
            
            // 添加额外字段
            if (isset($mappedItem['isTop'])) {
                $resultItem['isTop'] = $mappedItem['isTop'];
            }
            
            if (isset($mappedItem['id'])) {
                $resultItem['id'] = $mappedItem['id'];
            }
            
            $results[] = $resultItem;
        }
    }
    
    return $results;
}

// 获取合并结果
function getCombinedResults($search, $token, $diskType = 'baidu') {
    $results = [];
    $fieldMaps = [
        'TTZJB' => ['title' => 'question', 'answer' => 'answer'],
        'getJuzi' => ['title' => 'question', 'answer' => 'answer'],
        'sortWeb' => ['title' => 'question', 'answer' => 'answer', 'isTop' => 'isTop', 'id' => 'id'],
        'getDyfx' => ['title' => 'question', 'answer' => 'answer'],
        'getKK' => ['title' => 'question', 'answer' => 'answer'],
        'getXiaoyu' => ['title' => 'question', 'answer' => 'answer']
    ];

    // 构建所有API的请求配置
    $commonHeaders = [
        "Accept: */*",
        "Accept-Language: zh-CN,zh;q=0.9",
        "Cache-Control: no-cache",
        "Connection: keep-alive",
        "Content-Type: application/x-www-form-urlencoded; charset=UTF-8",
        "Origin: http://bo2000.com/",
        "Pragma: no-cache",
        "Referer: http://bo2000.com/app/index.html?id=211229kl&name=%E8%A5%BF%E6%B8%B8%E8%AE%B0&token=ofqb711vcs8",
        "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36",
        "X-Requested-With: XMLHttpRequest"
    ];

    $apiConfigs = [
        'TTZJB' => [
            'url' => "http://bo2000.com/v/api/getTTZJB",
            'data' => ['name' => $search, 'token' => $token],
            'headers' => $commonHeaders
        ],
        'getJuzi' => [
            'url' => "http://bo2000.com/v/api/getJuzi",
            'data' => ['name' => $search, 'token' => $token],
            'headers' => $commonHeaders
        ],
        'sortWeb' => [
            'url' => "http://bo2000.com/v/api/sortWeb",
            'data' => [
                'name' => $search, 
                'token' => $token,
                'tabN' => "movie_test",
                'topNo' => 10,
                'whr' => "question like \"%$search%\"",
                'orderBy' => "isTop DESC, date_time",
                'orderType' => "DESC",
                'keys' => "question,answer,isTop,id"
            ],
            'headers' => $commonHeaders
        ],
        'getDyfx' => [
            'url' => "http://bo2000.com/v/api/getDyfx",
            'data' => ['name' => $search, 'token' => $token],
            'headers' => $commonHeaders
        ],
        'getKK' => [
            'url' => "http://bo2000.com/v/api/getKK",
            'data' => ['name' => $search, 'token' => $token],
            'headers' => $commonHeaders
        ],
        'getXiaoyu' => [
            'url' => "http://bo2000.com/v/api/getXiaoyu",
            'data' => ['name' => $search, 'token' => $token],
            'headers' => $commonHeaders
        ]
    ];

    // 并行执行所有API请求
    $apiResponses = parallelApiRequests($apiConfigs);

    // 处理每个API的响应
    foreach ($apiResponses as $source => $response) {
        $apiData = json_decode($response, true);
        if (is_array($apiData)) {
            $results = array_merge($results, processApiData($apiData, $source, $fieldMaps[$source], $diskType));
        }
    }

    return $results;
}

// API主逻辑
try {
    // 检查必要参数
    if (!isset($_GET['search']) || empty(trim($_GET['search']))) {
        handleError("缺少必要的search参数");
    }

    $search = trim($_GET['search']);
    $diskType = $_GET['disk_type'] ?? 'baidu'; // 默认获取百度网盘链接
    
    // 验证网盘类型参数
    global $cloudDiskPatterns;
    if (!isset($cloudDiskPatterns[$diskType])) {
        handleError("不支持的网盘类型，支持的类型有：" . implode(', ', array_keys($cloudDiskPatterns)));
    }
    
    // 获取token并执行查询
    $token = getToken();
    $combinedResults = getCombinedResults($search, $token, $diskType);

    // 构建响应数据
    $response = [
        "list_path" => $combinedResults,
        "fields" => [
            "source" => "数据来源",
            "title" => "资源标题",
            "disk_type" => "网盘类型",
            "disk_name" => "网盘名称",
            "url" => "资源链接",
            "code" => "提取码",
            "answer" => "原始回答内容",
            "isTop" => "是否置顶",
            "id" => "资源ID"
        ],
        "meta" => [
            "search_term" => $search,
            "disk_type" => $diskType,
            "disk_name" => $cloudDiskPatterns[$diskType]['name'],
            "total_results" => count($combinedResults),
            "timestamp" => date('Y-m-d H:i:s')
        ]
    ];

    // 输出JSON响应
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

} catch (Exception $e) {
    handleError("API执行错误: " . $e->getMessage());
}