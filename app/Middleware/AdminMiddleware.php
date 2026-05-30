<?php
/**
 * 管理员中间件
 * 
 * 检查用户是否为管理员
 */

namespace App\Middleware;

class AdminMiddleware {
    public function handle(): void {
        $user = current_user();
        
        if (!$user) {
            redirect('/login');
        }
        
        if ($user['role'] !== 'admin') {
            $this->error('需要管理员权限');
        }
    }
    
    /**
     * 返回错误
     */
    private function error(string $message): void {
        if ($this->isAjaxRequest()) {
            error($message, null, 403);
        }
        
        echo view('errors/403', ['message' => $message]);
        exit;
    }
    
    /**
     * 检查是否为 AJAX 请求
     */
    private function isAjaxRequest(): bool {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }
}
