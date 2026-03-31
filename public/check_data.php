<?php
/**
 * 检查数据库数据
 */

require_once __DIR__ . '/../config/db_config.php';

try {
    $pdo = getDbConnection();
    
    // 检查分类
    echo "=== 分类数据 ===\n";
    $stmt = $pdo->query("SELECT source_category_id, name, image, is_sys FROM qf_source_category WHERE status = 0 ORDER BY sort DESC LIMIT 10");
    $cats = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($cats as $cat) {
        echo "ID: {$cat['source_category_id']}, 名称: {$cat['name']}, 系统: {$cat['is_sys']}\n";
    }
    
    // 检查资源数量
    echo "\n=== 资源统计 ===\n";
    $stmt = $pdo->query("SELECT COUNT(*) FROM qf_source WHERE status = 1 AND is_delete = 0");
    $total = $stmt->fetchColumn();
    echo "有效资源总数: $total\n";
    
    // 检查前5条资源
    echo "\n=== 最新资源 ===\n";
    $stmt = $pdo->query("SELECT source_id, title, vod_pic, create_time FROM qf_source WHERE status = 1 AND is_delete = 0 ORDER BY source_id DESC LIMIT 5");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "ID: {$row['source_id']}, 标题: {$row['title']}, 图片: " . ($row['vod_pic'] ? '有' : '无') . "\n";
    }
    
    // 检查配置
    echo "\n=== 网站配置 ===\n";
    $stmt = $pdo->query("SELECT conf_key, conf_value FROM qf_conf WHERE conf_key IN ('app_name', 'app_subname', 'logo')");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "{$row['conf_key']}: {$row['conf_value']}\n";
    }
    
} catch (Exception $e) {
    echo "错误: " . $e->getMessage() . "\n";
}
