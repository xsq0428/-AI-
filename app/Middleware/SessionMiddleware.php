<?php
/**
 * Session 中间件
 * 
 * 初始化 Session
 */

namespace App\Middleware;

class SessionMiddleware {
    public function handle(): void {
        if (session_status() === PHP_SESSION_NONE) {
            $lifetime = config('app.session.lifetime', 10080) * 60;
            ini_set('session.gc_maxlifetime', $lifetime);
            ini_set('session.cookie_lifetime', $lifetime);
            
            session_start();
            
            // 检查 Remember Me Token
            if (!isset($_SESSION['user_id']) && isset($_COOKIE['remember_token'])) {
                $this->checkRememberToken();
            }
        }
    }
    
    /**
     * 检查 Remember Me Cookie
     */
    private function checkRememberToken(): void {
        $token = $_COOKIE['remember_token'];
        
        if (empty($token)) {
            return;
        }
        
        $db = \App\Helpers\Database::getInstance();
        $user = $db->fetch('SELECT id, nickname, avatar FROM users WHERE remember_token = ?', [$token]);
        
        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nickname'] = $user['nickname'];
            $_SESSION['user_avatar'] = $user['avatar'];
            
            // 更新最后登录时间
            $db->update('users', [
                'last_login_at' => date('Y-m-d H:i:s'),
            ], 'id = ?', [$user['id']]);
        } else {
            // Token 无效，清除 Cookie
            setcookie('remember_token', '', time() - 3600, '/');
        }
    }
}
