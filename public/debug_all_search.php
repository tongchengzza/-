<?php
/**
 * 调试全网搜
 */

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/db_config.php';
require_once __DIR__ . '/../app/common.php';

use Lizhichao\Word\VicWord;

// 测试搜索
$title = '后妈';

// 先检查本地 is_time=1 的数据
$pdo = getDbConnection();
$stmt = $pdo->prepare("SELECT * FROM qf_source WHERE status=1 AND is_delete=0 AND is_time=1 AND title LIKE ? LIMIT 5");
$stmt->execute(["%$title%"]);
$localResults = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo "本地 is_time=1 数据: " . count($localResults) . " 条\n";

foreach ($localResults as $r) {
    echo "  - {$r['title']}\n";
}

// 测试 VicWord 分词
$fc = new VicWord();
$keywords = $fc->getAutoWord($title);
$keywords = filterAndExtractWords($keywords);
$keywords = array_filter($keywords, function($k) { return mb_strlen($k, 'UTF-8') > 1; });
$keywords = array_values($keywords);
echo "\n分词结果: " . json_encode($keywords, JSON_UNESCAPED_UNICODE) . "\n";

// 模拟 handleApi
echo "\n=== 模拟 API 调用 ===\n";
$line = [
    'url' => 'http://127.0.0.1/add.php',
    'method' => 'GET',
    'fixed_params' => '{"search": "{keyword}"}',
    'field_map' => '{"list_path": "list_path", "fields": {"title": "title", "url": "url"}}',
    'count' => 25,
    'pantype' => 0
];

$params = json_decode($line['fixed_params'], true);
foreach ($params as &$val) {
    $val = str_replace('{keyword}', $title, $val);
}
echo "最终参数: " . json_encode($params) . "\n";

$url = $line['url'] . '?' . http_build_query($params);
echo "请求URL: $url\n";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$r = curl_exec($ch);
curl_close($ch);

$data = json_decode($r, true);
if ($data && isset($data['list_path'])) {
    echo "API 返回 " . count($data['list_path']) . " 条结果\n";
} else {
    echo "API 返回格式异常\n";
    echo "原始响应: " . substr($r, 0, 500) . "\n";
}
