<?php
/**
 * 认证中间件
 * 
 * 检查用户是否已登录
 */

namespace App\Middleware;

class AuthMiddleware {
    public function handle(): void {
        if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
            // AJAX 请求返回 JSON
            if ($this->isAjaxRequest()) {
                error('请先登录', null, 401);
            }
            
            // 保存当前 URL 以便登录后跳转
            $_SESSION['intended_url'] = $_SERVER['REQUEST_URI'];
            redirect('/login');
        }
    }
    
    /**
     * 检查是否为 AJAX 请求
     */
    private function isAjaxRequest(): bool {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }
}
