<?php
/**
 * 追踪 all_search 流程
 */

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/db_config.php';
require_once __DIR__ . '/../app/common.php';

$pdo = getDbConnection();
$title = '后妈';

// Step 1: Check local DB
$stmt = $pdo->prepare("SELECT * FROM qf_source WHERE status=1 AND is_delete=0 AND is_time=1 AND title LIKE ? LIMIT 5");
$stmt->execute(["%$title%"]);
$localResults = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo "Step 1 - Local DB (is_time=1): " . count($localResults) . " 条\n";

// Step 2: Check line config
$stmt = $pdo->query("SELECT * FROM qf_api_list WHERE status=1 AND pantype=0 ORDER BY weight DESC LIMIT 1");
$line = $stmt->fetch(PDO::FETCH_ASSOC);
echo "Step 2 - API Line: " . ($line['name'] ?? 'none') . "\n";
echo "  URL: " . ($line['url'] ?? 'none') . "\n";

// Step 3: Direct API test
if ($line) {
    $params = json_decode($line['fixed_params'], true);
    foreach ($params as &$val) {
        $val = str_replace('{keyword}', $title, $val);
    }
    $url = $line['url'] . '?' . http_build_query($params);
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $response = curl_exec($ch);
    curl_close($ch);
    
    $apiData = json_decode($response, true);
    if ($apiData && isset($apiData['list_path'])) {
        echo "Step 3 - Direct API call: " . count($apiData['list_path']) . " 条\n";
        
        // Test field extraction
        $fieldMap = json_decode($line['field_map'], true);
        $extractList = [];
        $listData = $apiData['list_path'];
        
        foreach ($listData as $item) {
            $row = [];
            foreach ($fieldMap['fields'] as $targetKey => $sourcePath) {
                $value = $item;
                foreach (explode('.', $sourcePath) as $p) {
                    $value = $value[$p] ?? null;
                }
                $row[$targetKey] = $value;
            }
            if (!empty($row['url'])) {
                $extractList[] = $row;
            }
        }
        echo "Step 4 - Extracted results: " . count($extractList) . " 条\n";
        
        if (!empty($extractList)) {
            echo "Sample: " . json_encode($extractList[0], JSON_UNESCAPED_UNICODE) . "\n";
        }
    } else {
        echo "Step 3 - API call failed or no list_path\n";
        echo "Response: " . substr($response, 0, 300) . "\n";
    }
}
