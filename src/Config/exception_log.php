<?php
/**
 * ThinkPHP异常日志入库配置文件
 * 该配置会被ThinkPHP自动合并到框架配置中
 */
return [
    // 功能总开关
    'enable' => true,

    // 数据库连接配置（优先使用框架默认数据库，也可单独配置）
    'database' => [
        'prefix' => 'tp_', // 数据表前缀
        'table' => 'exception_log', // 异常日志表名
        // 若需单独连接数据库，可配置以下项（留空则使用框架默认DB配置）
        'hostname' => '',
        'database' => '',
        'username' => '',
        'password' => '',
        'hostport' => '',
        'charset' => 'utf8mb4',
    ],

    // 日志收集配置
    'collect' => [
        // 是否收集GET参数
        'get_params' => true,
        // 是否收集POST参数
        'post_params' => true,
        // 是否收集COOKIE
        'cookie' => false,
        // 是否收集SESSION（需注意性能）
        'session' => false,
        // 是否收集服务器环境信息
        'server' => true,
        // 排除的敏感字段（POST/GET中匹配的字段会被替换为***）
        'sensitive_fields' => ['password', 'pwd', 'token', 'auth_key'],
    ],

    // 日志清理配置
    'clean' => [
        // 是否自动清理过期日志
        'auto_clean' => true,
        // 日志保留天数（超过则清理）
        'expire_days' => 90,
    ],
];