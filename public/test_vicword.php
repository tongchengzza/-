<?php
/**
 * 测试 VicWord 分词
 */

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/common.php';

use Lizhichao\Word\VicWord;

$fc = new VicWord();

// 测试分词
$testWords = ['电影', '我在八零年代当后妈', '速度与激情', '电视剧'];

foreach ($testWords as $word) {
    $keywords = $fc->getAutoWord($word);
    $keywords = filterAndExtractWords($keywords);
    $keywords = array_filter($keywords, function($keyword) {
        return mb_strlen($keyword, 'UTF-8') > 1;
    });
    $keywords = array_values($keywords);
    
    echo "原文: $word\n";
    echo "分词结果: " . json_encode($keywords, JSON_UNESCAPED_UNICODE) . "\n\n";
}

// 直接用 SQL 测试
require_once __DIR__ . '/../config/db_config.php';
$pdo = getDbConnection();

// 测试 "电影" 分词后能否匹配
$keywords = $fc->getAutoWord('电影');
$keywords = filterAndExtractWords($keywords);
$keywords = array_filter($keywords, function($keyword) {
    return mb_strlen($keyword, 'UTF-8') > 1;
});
$keywords = array_values($keywords);

echo "=== 测试 '电影' 搜索 ===\n";
echo "分词后: " . json_encode($keywords) . "\n";

if (count($keywords) > 0) {
    $keyword = $keywords[0];
    $stmt = $pdo->prepare("SELECT source_id, title FROM qf_source WHERE status = 1 AND is_delete = 0 AND is_time = 0 AND title LIKE ? LIMIT 5");
    $stmt->execute(["%$keyword%"]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "匹配到 " . count($rows) . " 条\n";
    foreach ($rows as $row) {
        echo "  - {$row['title']}\n";
    }
}
