<?php
/**
 * 统一数据库配置
 * 从.env文件读取配置，避免硬编码
 */

// 解析.env文件
function parseEnvFile($filePath) {
    $config = [];
    if (file_exists($filePath)) {
        $content = file_get_contents($filePath);
        $lines = explode("\n", $content);
        
        $currentSection = '';
        foreach ($lines as $line) {
            $line = trim($line);
            
            // 跳过空行和注释
            if (empty($line) || $line[0] === ';' || $line[0] === '#') {
                continue;
            }
            
            // 检查是否是节头
            if (preg_match('/^\[([^\]]+)\]$/', $line, $matches)) {
                $currentSection = strtoupper($matches[1]);
                continue;
            }
            
            // 解析键值对
            if (strpos($line, '=') !== false) {
                list($key, $value) = explode('=', $line, 2);
                $key = trim($key);
                $value = trim($value);
                
                // 移除可能的引号
                if (($value[0] === '"' && $value[strlen($value)-1] === '"') || 
                    ($value[0] === "'" && $value[strlen($value)-1] === "'")) {
                    $value = substr($value, 1, -1);
                }
                
                if ($currentSection === 'DATABASE') {
                    $config[$key] = $value;
                } elseif ($currentSection === 'APP') {
                    $config[$key] = $value;
                } else {
                    $config[$key] = $value;
                }
            }
        }
    }
    return $config;
}

// 获取数据库配置
function getDbConfig() {
    $envFile = dirname(__DIR__) . DIRECTORY_SEPARATOR . '.env';
    $config = parseEnvFile($envFile);
    
    // 默认值
    $defaults = [
        'TYPE' => 'mysql',
        'HOSTNAME' => '127.0.0.1',
        'DATABASE' => '',
        'USERNAME' => 'root',
        'PASSWORD' => '',
        'HOSTPORT' => '3306',
        'CHARSET' => 'utf8mb4',
        'PREFIX' => 'qf_',
    ];
    
    // 合并配置
    foreach ($defaults as $key => $defaultValue) {
        if (!isset($config[$key])) {
            $config[$key] = $defaultValue;
        }
    }
    
    return $config;
}

// 获取数据库连接
function getDbConnection() {
    $config = getDbConfig();
    
    $host = $config['HOSTNAME'];
    $port = $config['HOSTPORT'];
    $dbname = $config['DATABASE'];
    $username = $config['USERNAME'];
    $password = $config['PASSWORD'];
    $charset = $config['CHARSET'];
    
    try {
        $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=$charset";
        $pdo = new PDO($dsn, $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $pdo;
    } catch (PDOException $e) {
        // 生产环境应该记录日志而不是直接显示错误
        if (defined('APP_DEBUG') && APP_DEBUG) {
            die("数据库连接失败: " . $e->getMessage());
        } else {
            die("数据库连接失败，请检查配置");
        }
    }
}

// 获取ThinkPHP风格的配置数组
function getThinkDbConfig() {
    $config = getDbConfig();
    
    return [
        // 数据库类型
        'type'            => $config['TYPE'],
        // 服务器地址
        'hostname'        => $config['HOSTNAME'],
        // 数据库名
        'database'        => $config['DATABASE'],
        // 用户名
        'username'        => $config['USERNAME'],
        // 密码
        'password'        => $config['PASSWORD'],
        // 端口
        'hostport'        => $config['HOSTPORT'],
        // 数据库连接参数
        'params'          => [],
        // 数据库编码默认采用utf8
        'charset'         => $config['CHARSET'],
        // 数据库表前缀
        'prefix'          => $config['PREFIX'],
        // 数据库调试模式
        'debug'           => defined('APP_DEBUG') ? APP_DEBUG : false,
        // 数据库部署方式:0 集中式(单一服务器),1 分布式(主从服务器)
        'deploy'          => 0,
        // 数据库读写是否分离 主从式有效
        'rw_separate'     => false,
        // 读写分离后 主服务器数量
        'master_num'      => 1,
        // 指定从服务器序号
        'slave_no'        => '',
        // 是否严格检查字段是否存在
        'fields_strict'   => true,
        // 是否需要断线重连
        'break_reconnect' => false,
        // 监听SQL
        'trigger_sql'     => defined('APP_DEBUG') ? APP_DEBUG : true,
        // 开启字段缓存
        'fields_cache'    => false,
    ];
}

// 自动加载配置（如果直接访问此文件）
if (php_sapi_name() === 'cli') {
    // 命令行模式测试
    $config = getDbConfig();
    echo "数据库配置:\n";
    foreach ($config as $key => $value) {
        if (in_array($key, ['HOSTNAME', 'DATABASE', 'USERNAME', 'PASSWORD', 'HOSTPORT'])) {
            echo "$key: $value\n";
        }
    }
    
    // 测试连接
    try {
        $pdo = getDbConnection();
        echo "\n数据库连接测试: ✓ 成功\n";
    } catch (Exception $e) {
        echo "\n数据库连接测试: ✗ 失败 - " . $e->getMessage() . "\n";
    }
}
?>