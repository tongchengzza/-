<?php
// Test if ApiListModel works correctly
header('Content-Type: text/plain; charset=utf-8');

require __DIR__ . '/../vendor/autoload.php';

// Bootstrap ThinkPHP
$app = new \think\App();
\think\facade\Db::setConfig([
    'type'     => 'mysql',
    'hostname' => '127.0.0.1',
    'database' => 'xinyue_search',
    'username' => 'root',
    'password' => 'root',
    'hostport' => '3306',
    'charset'  => 'utf8mb4',
]);

$apiListModel = new \app\model\ApiList();
$apis = $apiListModel->where('status', 1)
    ->order('weight', 'desc')
    ->select()
    ->toArray();

echo "Found " . count($apis) . " APIs:\n";
foreach ($apis as $api) {
    echo "- id={$api['id']}, name={$api['name']}, url={$api['url']}, weight={$api['weight']}\n";
}