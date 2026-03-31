<?php
/**
 * 电影天堂搜索API - 备用源
 * 主要返回百度网盘链接
 */
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

$keyword = $_GET['q'] ?? $_POST['q'] ?? '';
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 10;

if (empty($keyword)) {
    echo json_encode(['code' => 400, 'msg' => '关键词不能为空', 'data' => []]);
    exit;
}

// 这个API需要实际可用的搜索源
// 这里返回空数据，实际使用时请替换为可用的API
echo json_encode([
    'code' => 200,
    'msg' => 'success',
    'data' => [],
    'source' => 'dytt'
], JSON_UNESCAPED_UNICODE);