<?php
/**
 * 直接测试 all_search
 */

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/db_config.php';

// 直接实例化并调用
$other = new \app\api\controller\Other(null);

// 清除缓存
$cacheKey = '后妈';
echo "Cache exists before: " . (\think\facade\Cache::has($cacheKey) ? 'yes' : 'no') . "\n";

// 直接调用 all_search
$result = $other->all_search('后妈');

echo "Result count: " . count($result) . "\n";
if (!empty($result)) {
    foreach (array_slice($result, 0, 3) as $item) {
        echo "  - {$item['title']}: {$item['url']}\n";
    }
}
