<?php
/**
 * 检查 ThinkPHP Config
 */

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/db_config.php';

echo "Config('qfshop.is_quan_zc'): " . Config('qfshop.is_quan_zc') . "\n";
echo "Config('qfshop.is_quan_type'): " . Config('qfshop.is_quan_type') . "\n";
echo "Config('qfshop.search_type'): " . Config('qfshop.search_type') . "\n";
