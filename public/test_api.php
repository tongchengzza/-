<?php
/**
 * 测试搜索API接口
 */

require_once __DIR__ . '/../vendor/autoload.php';

// 创建应用
$app = new think\App();
$http = $app->http;

// 模拟搜索请求
$_SERVER['REQUEST_URI'] = '/api/search/index';
$_SERVER['REQUEST_METHOD'] = 'POST';
$_POST = [
    'title' => '电影',
    'page_no' => 1,
    'page_size' => 10,
    'search_type' => 1
];

// 执行API
$response = $http->run();
echo $response->getContent();
