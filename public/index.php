<?php
/**
 * 应用入口文件
 */

define('ROOT_PATH', dirname(__DIR__));
define('PUBLIC_PATH', __DIR__);
define('APP_PATH', ROOT_PATH . '/app');

require_once ROOT_PATH . '/vendor/autoload.php';

use Dotenv\Dotenv;
$dotenv = Dotenv::createImmutable(ROOT_PATH);
$dotenv->load();

if (getenv('APP_DEBUG') === 'true') {
    error_reporting(-1);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

date_default_timezone_set(getenv('APP_TIMEZONE') ?: 'Asia/Shanghai');

if (session_status() === PHP_SESSION_NONE) {
    // Session cookie 配置（支持 HTTPS 和跨域）
    if (getenv('SESSION_COOKIE_SECURE') === 'true') {
        ini_set('session.cookie_secure', 1);
    }
    if (getenv('SESSION_COOKIE_SAMESITE') === 'None') {
        ini_set('session.cookie_samesite', 'None');
    }
    ini_set('session.cookie_httponly', 1);
    session_start();
}
}
if (getenv("SESSION_COOKIE_SAMESITE") === "None") {
    ini_set("session.cookie_samesite", "None");
}
ini_set("session.cookie_httponly", 1);
}

class Route {
    private string $method;
    private string $path;
    private string|array $handler;
    private array $middlewares = [];
    
    public function __construct(string $method, string $path, string|array $handler) {
        $this->method = $method;
        $this->path = $path;
        $this->handler = $handler;
    }
    
    public function middleware(string $name): self {
        $this->middlewares[] = $name;
        return $this;
    }
    
    public function getMiddleware(): array {
        return $this->middlewares;
    }
    
    public function getHandler() {
        return $this->handler;
    }
    
    public function getPattern(): string {
        return preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<$1>[^/]+)', $this->path);
    }
    
    public function getMethod(): string {
        return $this->method;
    }
}

class Router {
    private static array $routes = [];
    private static string $basePath = '/';
    
    public static function get(string $path, string|array $handler): Route {
        return self::register('GET', $path, $handler);
    }
    
    public static function post(string $path, string|array $handler): Route {
        return self::register('POST', $path, $handler);
    }
    
    public static function put(string $path, string|array $handler): Route {
        return self::register('PUT', $path, $handler);
    }
    
    public static function delete(string $path, string|array $handler): Route {
        return self::register('DELETE', $path, $handler);
    }
    
    public static function patch(string $path, string|array $handler): Route {
        return self::register('PATCH', $path, $handler);
    }
    
    private static function register(string $method, string $path, string|array $handler): Route {
        $route = new Route($method, $path, $handler);
        self::$routes[] = $route;
        return $route;
    }
    
    public static function dispatch(): void {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        
        if ($basePath = getenv('APP_BASE_PATH')) {
            self::$basePath = $basePath;
            $uri = str_replace($basePath, '', $uri);
        }
        
        if ($uri === '/') {
            $uri = '/';
        }
        
        foreach (self::$routes as $route) {
            $pattern = '#^' . $route->getPattern() . '$#';
            
            if (preg_match($pattern, $uri, $matches)) {
                if ($route->getMethod() !== $method) {
                    continue;
                }
                
                foreach ($route->getMiddleware() as $middleware) {
                    self::checkMiddleware($middleware, $route);
                }
                
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                self::executeHandler($route->getHandler(), $params);
                return;
            }
        }
        
        http_response_code(404);
        echo self::render404();
    }
    
    private static function checkMiddleware(string $name, Route $route): void {
        if ($name === 'admin') {
            if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'admin') {
                http_response_code(403);
                die('禁止访问：需要管理员权限');
            }
        }
    }
    
    private static function executeHandler(string|array $handler, array $params): void {
        if (is_string($handler)) {
            [$controller, $method] = explode('@', $handler);
            $controllerClass = "App\\Controllers\\{$controller}";
            
            if (!class_exists($controllerClass)) {
                throw new Exception("Controller not found: {$controllerClass}");
            }
            
            $controllerInstance = new $controllerClass();
            call_user_func_array([$controllerInstance, $method], array_values($params));
        } else {
            call_user_func_array($handler, array_values($params));
        }
    }
    
    private static function render404(): string {
        return <<<HTML
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - 页面未找到</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Microsoft YaHei', sans-serif; background: #f8fafc; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .container { text-align: center; padding: 48px; }
        h1 { font-size: 96px; color: #1E40AF; font-weight: 700; line-height: 1; }
        h2 { font-size: 24px; color: #0f172a; margin: 16px 0; }
        p { color: #64748b; margin-bottom: 32px; }
        a { display: inline-block; padding: 12px 32px; background: #1E40AF; color: white; text-decoration: none; border-radius: 8px; font-weight: 500; transition: all 0.2s; }
        a:hover { background: #1E3A8A; transform: translateY(-2px); }
    </style>
</head>
<body>
    <div class="container">
        <h1>404</h1>
        <h2>页面未找到</h2>
        <p>抱歉，您访问的页面不存在或已被移除</p>
        <a href="/">返回首页</a>
    </div>
</body>
</html>
HTML;
    }
    
    public static function getRoutes(): array {
        return self::$routes;
    }
}

try {
    require_once ROOT_PATH . '/routes/web.php';
    Router::dispatch();
} catch (Throwable $e) {
    if (true) {
        echo "<h1>Error:</h1>";
        echo "<p><strong>" . get_class($e) . ":</strong> " . $e->getMessage() . "</p>";
        echo "<p>File: " . $e->getFile() . ":" . $e->getLine() . "</p>";
        echo "<pre>" . $e->getTraceAsString() . "</pre>";
    } else {
        http_response_code(500);
        echo "<h1>500 Error</h1>";
    }
}

// 错误日志
ini_set('log_errors', 1);
ini_set('error_log', '/tmp/php_errors.log');
