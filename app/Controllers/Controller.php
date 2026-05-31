<?php
/**
 * 基础控制器类
 * 
 * 所有控制器的基类
 */

namespace App\Controllers;

use App\Helpers\Database;

class Controller {
    protected Database $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * 渲染视图并返回响应
     */
    protected function view(string $template, array $data = [], string $layout = 'main'): void {
        $content = view($template, $data);
        
        if ($layout) {
            layout($layout, ['content' => $content]);
        } else {
            echo $content;
        }
    }
    
    /**
     * 返回 JSON 响应
     */
    protected function json(array $data, int $statusCode = 200): void {
        response($data, $statusCode);
    }
    
    /**
     * 返回成功响应
     */
    protected function success($data = null, string $message = '操作成功', int $statusCode = 200): void {
        success($data, $message, $statusCode);
    }
    
    /**
     * 返回错误响应
     */
    protected function error(string $message, $data = null, int $statusCode = 400): void {
        error($message, $data, $statusCode);
    }
    
    /**
     * 重定向
     */
    protected function redirect(string $url): void {
        redirect($url);
    }
    
    /**
     * 获取请求参数
     */
    protected function input(string $key, $default = null) {
        return $_REQUEST[$key] ?? $default;
    }
    
    /**
     * 获取 POST 参数
     */
    protected function post(string $key, $default = null) {
        return $_POST[$key] ?? $default;
    }
    
    /**
     * 获取 GET 参数
     */
    protected function get(string $key, $default = null) {
        return $_GET[$key] ?? $default;
    }
    
    /**
     * 获取所有请求数据
     */
    protected function all(): array {
        return array_merge($_GET, $_POST);
    }
    
    /**
     * 验证 CSRF Token
     */
    protected function validateCsrfToken(): bool {
        $token = null;
        
        // 从 POST/GET 获取
        if (!$token) {
            $token = $_POST['_token'] ?? $_GET['_token'] ?? null;
        }
        
        // 如果是 JSON 请求，从 body 获取
        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
        if (!$token && stripos($contentType, 'application/json') !== false) {
            $rawInput = file_get_contents('php://input');
            $input = json_decode($rawInput, true);
            if ($input !== null) {
                $token = $input['_token'] ?? null;
            }
        }
        
        if (!$token) {
            return false;
        }
        
        return $token === csrf_token();
    }
    
    /**
     * 要求 CSRF Token 验证
     */
    protected function requireCsrfToken(): void {
        if (!$this->validateCsrfToken()) {
            $this->error('CSRF token 验证失败', null, 403);
        }
    }
    
    /**
     * 验证必填字段
     */
    protected function validateRequired(array $fields): array {
        $errors = [];
        
        foreach ($fields as $field => $label) {
            $value = $this->input($field);
            if (empty($value)) {
                $errors[$field] = "{$label} 不能为空";
            }
        }
        
        return $errors;
    }
    
    /**
     * 验证邮箱格式
     */
    protected function validateEmail(string $email): bool {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
    
    /**
     * 验证手机号格式
     */
    protected function validatePhone(string $phone): bool {
        return preg_match('/^1[3-9]\d{9}$/', $phone) === 1;
    }
    
    /**
     * 验证密码强度
     */
    protected function validatePassword(string $password): array {
        $errors = [];
        $minLength = config('app.password_min_length', 6);
        
        if (strlen($password) < $minLength) {
            $errors['password'] = "密码长度不能少于 {$minLength} 位";
        }
        
        if (config('app.password_require_letter', true) && !preg_match('/[a-zA-Z]/', $password)) {
            $errors['password'] = "密码必须包含字母";
        }
        
        if (config('app.password_require_number', true) && !preg_match('/[0-9]/', $password)) {
            $errors['password'] = "密码必须包含数字";
        }
        
        return $errors;
    }
    
    /**
     * 清理 XSS
     */
    protected function clean(string $input): string {
        return clean_input($input);
    }
    
    /**
     * 记录日志
     */
    protected function log(string $message, array $context = []): void {
        logger($message, $context);
    }
}
