<?php
/**
 * 调试搜索问题
 */

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/db_config.php';

// 模拟搜索请求
$_POST = [
    'title' => '后妈',
    'page_no' => 1,
    'page_size' => 10,
    'search_type' => 1
];

// 创建应用
$app = new think\App();
$http = $app->http;

// 手动调用 Source 模型的 getList 方法
$SourceModel = new \app\model\Source();
$result = $SourceModel->getList($_POST);

echo "API 返回结果:\n";
echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
