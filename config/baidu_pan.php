<?php
// 配置文件 config/baidu_pan.php
return [
    // 百度网盘 API 配置
    'api' => [
        'base_url' => 'https://pan.baidu.com/rest/2.0/',
        'app_key' => 'your_app_key',
        'app_secret' => 'your_app_secret'
    ],

    // 网盘清理策略
    'cleanup' => [
        'default_threshold' => 4000,  // GB
        'default_target_free' => 2000,  // GB
        'ignore_paths' => [
            '/文档', 
            '/图片', 
            '/视频',
            '/重要文件'
        ],
        // 不删除最近创建的文件
        'min_file_age' => 30 * 24 * 60 * 60  // 30天
    ],

    // 日志和监控配置
    'monitoring' => [
        // 清理失败通知邮件
        'notify_email' => 'admin@example.com',
        
        // 日志保留策略
        'log_retention_days' => 90
    ]
];