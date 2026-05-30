<?php
/**
 * 应用配置文件
 */

return [
    // 应用基础配置
    'name' => env('APP_NAME', '科目一在线考试系统'),
    'env' => env('APP_ENV', 'production'),
    'debug' => env('APP_DEBUG', false),
    'url' => env('APP_URL', 'http://localhost'),
    'timezone' => env('APP_TIMEZONE', 'Asia/Shanghai'),
    'locale' => 'zh-CN',
    'fallback_locale' => 'zh-CN',
    
    // 安全配置
    'cipher' => 'AES-256-CBC',
    'key' => env('APP_KEY'),
    'password_min_length' => (int) env('PASSWORD_MIN_LENGTH', 6),
    'password_require_letter' => env('PASSWORD_REQUIRE_LETTER', true),
    'password_require_number' => env('PASSWORD_REQUIRE_NUMBER', true),
    
    // 会话配置
    'session' => [
        'lifetime' => (int) env('SESSION_LIFETIME', 10080), // 7 天
        'driver' => env('SESSION_DRIVER', 'file'),
        'secure' => env('SESSION_SECURE', false),
        'path' => '/',
        'domain' => env('SESSION_DOMAIN', null),
        'http_only' => true,
        'same_site' => 'lax',
    ],
    
    // 缓存配置
    'cache' => [
        'driver' => env('CACHE_DRIVER', 'file'),
        'prefix' => env('CACHE_PREFIX', 'driver_exam'),
        'ttl' => 3600,
    ],
    
    // 视图配置
    'view' => [
        'paths' => [
            __DIR__ . '/../templates/pages',
            __DIR__ . '/../templates/partials',
        ],
        'compiled_path' => __DIR__ . '/../storage/cache/views',
        'debug' => env('APP_DEBUG', false),
        'auto_reload' => env('APP_DEBUG', false),
    ],
    
    // 邮件配置
    'mail' => [
        'driver' => env('MAIL_DRIVER', 'smtp'),
        'host' => env('MAIL_HOST', 'smtp.mailtrap.io'),
        'port' => (int) env('MAIL_PORT', 587),
        'from' => [
            'address' => env('MAIL_FROM_ADDRESS', 'noreply@example.com'),
            'name' => env('MAIL_FROM_NAME', '科目一在线考试系统'),
        ],
        'encryption' => env('MAIL_ENCRYPTION', 'tls'),
        'username' => env('MAIL_USERNAME'),
        'password' => env('MAIL_PASSWORD'),
    ],
    
    // 上传配置
    'upload' => [
        'max_size' => (int) env('UPLOAD_MAX_SIZE', 10485760), // 10MB
        'allowed_types' => explode(',', env('UPLOAD_ALLOWED_TYPES', 'jpg,jpeg,png,gif,webp')),
        'path' => __DIR__ . '/../public/uploads',
        'url' => '/uploads',
    ],
    
    // 分页配置
    'pagination' => [
        'page_size' => (int) env('PAGE_SIZE', 20),
        'exam_questions' => (int) env('EXAM_QUESTIONS_COUNT', 100),
        'exam_time_limit' => (int) env('EXAM_TIME_LIMIT', 45), // 分钟
        'practice_page_size' => (int) env('PRACTICE_PAGE_SIZE', 1),
    ],
    
    // 中间件配置
    'middleware' => [
        'web' => [
            App\Middleware\SessionMiddleware::class,
            App\Middleware\CsrfMiddleware::class,
            App\Middleware\LocaleMiddleware::class,
        ],
        'auth' => [
            App\Middleware\AuthMiddleware::class,
        ],
        'admin' => [
            App\Middleware\AuthMiddleware::class,
            App\Middleware\AdminMiddleware::class,
        ],
        'api' => [
            App\Middleware\ApiMiddleware::class,
        ],
    ],
];
