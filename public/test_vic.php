<?php
/**
 * 测试 VicWord 和搜索
 */

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/common.php';

use Lizhichao\Word\VicWord;

$fc = new VicWord();

$word = '后妈';
$keywords = $fc->getAutoWord($word);
echo "原始 VicWord 输出: " . json_encode($keywords, JSON_UNESCAPED_UNICODE) . "\n";

$keywords = filterAndExtractWords($keywords);
echo "filterAndExtractWords 后: " . json_encode($keywords, JSON_UNESCAPED_UNICODE) . "\n";

$keywords = array_filter($keywords, function($keyword) {
    return mb_strlen($keyword, 'UTF-8') > 1;
});
echo "array_filter 后: " . json_encode($keywords, JSON_UNESCAPED_UNICODE) . "\n";

$keywords = array_values($keywords);
echo "array_values 后: " . json_encode($keywords, JSON_UNESCAPED_UNICODE) . "\n";

echo "\n检查 '后妈' 长度: " . mb_strlen('后妈', 'UTF-8') . "\n";
