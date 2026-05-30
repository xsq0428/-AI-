<?php
/**
 * 全局辅助函数
 * 
 * 这些函数可以在应用的任何地方调用
 */

if (!function_exists('env')) {
    /**
     * 获取环境变量值
     */
    function env(string $key, $default = null) {
        $value = getenv($key);
        if ($value === false) {
            return $default;
        }
        
        // 类型转换
        switch (strtolower($value)) {
            case 'true':
            case '(true)':
                return true;
            case 'false':
            case '(false)':
                return false;
            case 'empty':
            case '(empty)':
                return '';
            case 'null':
            case '(null)':
                return null;
        }
        
        // 数字转换
        if (is_numeric($value)) {
            return strpos($value, '.') === false ? (int) $value : (float) $value;
        }
        
        return $value;
    }
}

if (!function_exists('config')) {
    /**
     * 获取配置值
     */
    function config(string $key, $default = null) {
        static $configs = [];
        
        $file = explode('.', $key)[0];
        
        if (!isset($configs[$file])) {
            $configPath = ROOT_PATH . "/config/{$file}.php";
            if (file_exists($configPath)) {
                $configs[$file] = require $configPath;
            } else {
                return $default;
            }
        }
        
        $keys = explode('.', $key);
        array_shift($keys);
        
        $value = $configs[$file];
        foreach ($keys as $k) {
            if (is_array($value) && array_key_exists($k, $value)) {
                $value = $value[$k];
            } else {
                return $default;
            }
        }
        
        return $value;
    }
}

if (!function_exists('redirect')) {
    /**
     * 重定向
     */
    function redirect(string $url, int $statusCode = 302): void {
        header("Location: {$url}", true, $statusCode);
        exit;
    }
}

if (!function_exists('view')) {
    /**
     * 渲染视图
     */
    function view(string $template, array $data = []): string {
        extract($data);
        
        $templatePath = ROOT_PATH . "/templates/pages/{$template}.php";
        
        if (!file_exists($templatePath)) {
            throw new RuntimeException("View not found: {$template}");
        }
        
        ob_start();
        include $templatePath;
        return ob_get_clean();
    }
}

if (!function_exists('layout')) {
    /**
     * 渲染布局
     */
    function layout(string $layout, array $data = []): void {
        $layoutPath = ROOT_PATH . "/templates/layouts/{$layout}.php";
        
        if (!file_exists($layoutPath)) {
            throw new RuntimeException("Layout not found: {$layout}");
        }
        
        extract($data);
        include $layoutPath;
    }
}

if (!function_exists('partial')) {
    /**
     * 渲染局部视图
     */
    function partial(string $template, array $data = []): string {
        extract($data);
        
        $templatePath = ROOT_PATH . "/templates/partials/{$template}.php";
        
        if (!file_exists($templatePath)) {
            throw new RuntimeException("Partial not found: {$template}");
        }
        
        ob_start();
        include $templatePath;
        return ob_get_clean();
    }
}

if (!function_exists('response')) {
    /**
     * JSON 响应
     */
    function response(array $data, int $statusCode = 200): void {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }
}

if (!function_exists('success')) {
    /**
     * 成功响应
     */
    function success($data = null, string $message = '操作成功', int $statusCode = 200): void {
        response([
            'success' => true,
            'message' => $message,
            'data' => $data
        ], $statusCode);
    }
}

if (!function_exists('error')) {
    /**
     * 错误响应
     */
    function error(string $message, $data = null, int $statusCode = 400): void {
        response([
            'success' => false,
            'message' => $message,
            'data' => $data
        ], $statusCode);
    }
}

if (!function_exists('asset')) {
    /**
     * 生成资源 URL
     */
    function asset(string $path): string {
        return '/assets/' . ltrim($path, '/');
    }
}

if (!function_exists('url')) {
    /**
     * 生成 URL
     */
    function url(string $path): string {
        $baseUrl = rtrim(getenv('APP_URL') ?: '', '/');
        return $baseUrl . '/' . ltrim($path, '/');
    }
}

if (!function_exists('csrf_token')) {
    /**
     * 获取 CSRF Token
     */
    function csrf_token(): string {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
}

if (!function_exists('csrf_field')) {
    /**
     * 生成 CSRF 隐藏字段
     */
    function csrf_field(): string {
        return '<input type="hidden" name="_token" value="' . csrf_token() . '">';
    }
}

if (!function_exists('csrf_meta')) {
    /**
     * 生成 CSRF meta 标签
     */
    function csrf_meta(): string {
        return '<meta name="csrf-token" content="' . csrf_token() . '">';
    }
}

if (!function_exists('is_logged_in')) {
    /**
     * 检查用户是否登录
     */
    function is_logged_in(): bool {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }
}

if (!function_exists('current_user')) {
    /**
     * 获取当前登录用户
     */
    function current_user(): ?array {
        if (!is_logged_in()) {
            return null;
        }
        
        static $user = null;
        if ($user === null) {
            $db = \App\Helpers\Database::getInstance();
            $user = $db->execute('SELECT * FROM users WHERE id = ?', [$_SESSION['user_id']])->fetch();
        }
        return $user;
    }
}

if (!function_exists('auth_user')) {
    /**
     * 获取当前登录用户（别名）
     */
    function auth_user(): ?array {
        return current_user();
    }
}

if (!function_exists('require_auth')) {
    /**
     * 要求用户登录
     */
    function require_auth(): void {
        if (!is_logged_in()) {
            redirect('/login');
        }
    }
}

if (!function_exists('require_admin')) {
    /**
     * 要求管理员权限
     */
    function require_admin(): void {
        require_auth();
        
        $user = current_user();
        if (!$user || $user['role'] !== 'admin') {
            redirect('/');
        }
    }
}

if (!function_exists('dd')) {
    /**
     * 调试输出并终止
     */
    function dd($var): void {
        echo '<pre>';
        var_dump($var);
        echo '</pre>';
        exit;
    }
}

if (!function_exists('dump')) {
    /**
     * 调试输出
     */
    function dump($var): void {
        echo '<pre>';
        var_dump($var);
        echo '</pre>';
    }
}

if (!function_exists('logger')) {
    /**
     * 日志记录
     */
    function logger(string $message, array $context = []): void {
        $logFile = ROOT_PATH . '/storage/logs/app.log';
        $timestamp = date('Y-m-d H:i:s');
        $formattedMessage = "[{$timestamp}] {$message}";
        
        if (!empty($context)) {
            $formattedMessage .= ' ' . json_encode($context, JSON_UNESCAPED_UNICODE);
        }
        
        $formattedMessage .= PHP_EOL;
        
        // 确保日志目录存在
        $logDir = dirname($logFile);
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }
        
        file_put_contents($logFile, $formattedMessage, FILE_APPEND);
    }
}

if (!function_exists('format_time')) {
    /**
     * 格式化时间
     */
    function format_time(string $datetime, string $format = 'Y-m-d H:i:s'): string {
        $timestamp = strtotime($datetime);
        return date($format, $timestamp);
    }
}

if (!function_exists('format_duration')) {
    /**
     * 格式化时长（秒转为时分秒）
     */
    function format_duration(int $seconds): string {
        $hours = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);
        $secs = $seconds % 60;
        
        if ($hours > 0) {
            return sprintf('%d小时 %d分 %d秒', $hours, $minutes, $secs);
        } elseif ($minutes > 0) {
            return sprintf('%d分 %d秒', $minutes, $secs);
        } else {
            return sprintf('%d秒', $secs);
        }
    }
}

if (!function_exists('format_score')) {
    /**
     * 格式化分数
     */
    function format_score(float $score): string {
        return number_format($score, 2);
    }
}

if (!function_exists('random_string')) {
    /**
     * 生成随机字符串
     */
    function random_string(int $length = 16, bool $specialChars = false): string {
        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        if ($specialChars) {
            $chars .= '!@#$%^&*()-_=+[]{}|;:,.<>?';
        }
        
        $result = '';
        $max = strlen($chars) - 1;
        
        for ($i = 0; $i < $length; $i++) {
            $result .= $chars[random_int(0, $max)];
        }
        
        return $result;
    }
}

if (!function_exists('generate_password_hash')) {
    /**
     * 生成密码哈希
     */
    function generate_password_hash(string $password): string {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    }
}

if (!function_exists('verify_password')) {
    /**
     * 验证密码
     */
    function verify_password(string $password, string $hash): bool {
        return password_verify($password, $hash);
    }
}

if (!function_exists('clean_input')) {
    /**
     * 清理输入
     */
    function clean_input(string $input): string {
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('generate_verification_code')) {
    /**
     * 生成验证码
     */
    function generate_verification_code(int $length = 6): string {
        return str_pad(random_int(0, pow(10, $length) - 1), $length, '0', STR_PAD_LEFT);
    }
}

/**
 * Escape HTML entities
 */
function esc_html(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
