<?php
/**
 * 数据库配置文件（MySQL 5.6+ 兼容）
 * 
 * 注意：生产环境中请确保：
 * 1. 使用强密码
 * 2. 限制数据库用户权限（仅授予必要权限）
 * 3. 使用环境变量存储敏感信息
 * 4. MySQL 5.6+ 需要启用 utf8mb4 支持
 */

return [
    // 默认数据库连接
    'default' => env('DB_CONNECTION', 'mysql'),
    
    // 数据库连接配置
    'connections' => [
        'mysql' => [
            'driver' => 'mysql',
            'host' => env('DB_HOST', 'localhost'),
            'port' => env('DB_PORT', '3306'),
            'database' => env('DB_DATABASE', 'driver_exam'),
            'username' => env('DB_USERNAME', 'root'),
            'password' => env('DB_PASSWORD', ''),
            
            // MySQL 5.6+ 字符集配置
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            
            // 兼容模式配置
            'strict' => false,  // MySQL 5.6 建议关闭严格模式
            'engine' => 'InnoDB',
            'timezone' => '+08:00',
            
            // 连接选项
            'options' => [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                
                // MySQL 5.6+ 初始化命令
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
                
                // 兼容 MySQL 5.6+ 的 SQL 模式
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET SESSION sql_mode = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION'",
            ],
            
            // 连接池配置
            'pool' => [
                'min_connections' => 1,
                'max_connections' => 10,
                'connect_timeout' => 10,
                'wait_timeout' => 600,
            ],
        ],
    ],
    
    // 迁移配置
    'migrations' => [
        'table' => 'migrations',
        'path' => __DIR__ . '/../database/migrations',
    ],
    
    // Redis 配置（可选，用于缓存和会话）
    'redis' => [
        'client' => env('REDIS_CLIENT', 'phpredis'),
        'default' => [
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'password' => env('REDIS_PASSWORD', null),
            'port' => env('REDIS_PORT', 6379),
            'database' => env('REDIS_DB', 0),
        ],
        'cache' => [
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'password' => env('REDIS_PASSWORD', null),
            'port' => env('REDIS_PORT', 6379),
            'database' => env('REDIS_CACHE_DB', 1),
        ],
    ],
];
