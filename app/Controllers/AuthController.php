<?php
/**
 * 认证控制器
 * 
 * 处理用户登录、注册、登出等认证相关功能
 */

namespace App\Controllers;

use App\Helpers\Database;

class AuthController extends Controller {
    /**
     * 显示登录页面
     */
    public function showLogin(): void {
        // 已登录用户重定向
        if (is_logged_in()) {
            redirect('/');
        }
        
        $this->view('auth/login', [
            'title' => '登录',
            'error' => $_SESSION['login_error'] ?? null,
            'success' => $_SESSION['login_success'] ?? null,
            'old' => $_SESSION['old_input'] ?? []
        ]);
        
        // 清除临时数据
        unset($_SESSION['login_error']);
        unset($_SESSION['login_success']);
        unset($_SESSION['old_input']);
    }
    
    /**
     * 处理登录
     */
    public function login(): void {
        // 验证 CSRF
        if (!$this->validateCsrfToken()) {
            redirect('/login');
            return;
        }
        
        $account = $this->post('account');
        $password = $this->post('password');
        $remember = $this->post('remember') === 'on';
        
        // 验证必填字段
        if (empty($account) || empty($password)) {
            $_SESSION['login_error'] = '请输入账号和密码';
            redirect('/login');
            return;
        }
        
        // 查询用户
        $db = Database::getInstance();
        
        // 支持手机号或邮箱登录
        $sql = 'SELECT * FROM users WHERE ' . 
               (filter_var($account, FILTER_VALIDATE_EMAIL) ? 'email = ?' : 'phone = ?');
        
        $user = $db->fetch($sql, [$account]);
        
        // 用户不存在
        if (!$user) {
            $_SESSION['login_error'] = '账号不存在';
            redirect('/login');
            return;
        }
        
        // 验证密码
        if (!verify_password($password, $user['password_hash'])) {
            // 验证码错误次数
            $failedAttempts = ($user['failed_login_attempts'] ?? 0) + 1;
            
            // 锁定账号检查
            if ($failedAttempts >= 5) {
                $db->update('users', [
                    'is_locked' => 1,
                    'locked_until' => date('Y-m-d H:i:s', strtotime('+30 minutes')),
                    'failed_login_attempts' => $failedAttempts
                ], 'id = ?', [$user['id']]);
                
                $_SESSION['login_error'] = '密码错误次数过多，账号已锁定 30 分钟';
                redirect('/login');
                return;
            }
            
            // 更新失败次数
            $db->update('users', [
                'failed_login_attempts' => $failedAttempts
            ], 'id = ?', [$user['id']]);
            
            $remainingAttempts = 5 - $failedAttempts;
            $_SESSION['login_error'] = "密码错误，剩余尝试次数 {$remainingAttempts} 次";
            redirect('/login');
            return;
        }
        
        // 检查账号是否被锁定
        if (!empty($user['is_locked']) && !empty($user['locked_until'])) {
            $lockedUntil = strtotime($user['locked_until']);
            if (time() < $lockedUntil) {
                $minutesLeft = ceil(($lockedUntil - time()) / 60);
                $_SESSION['login_error'] = "账号已锁定，请在 {$minutesLeft} 分钟后重试";
                redirect('/login');
                return;
            }
            // 解锁账号
            $db->update('users', [
                'is_locked' => 0,
                'locked_until' => null,
                'failed_login_attempts' => 0
            ], 'id = ?', [$user['id']]);
        }
        
        // 登录成功
        $this->loginUser($user, $remember);
        
        // 记录登录日志
        $db->insert('operation_logs', [
            'user_id' => $user['id'],
            'action' => 'user_login',
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
        ]);
        
        // 重定向到预期页面或首页
        $intended = $_SESSION['intended_url'] ?? '/';
        unset($_SESSION['intended_url']);
        
        redirect($intended);
    }
    
    /**
     * 显示注册页面
     */
    public function showRegister(): void {
        // 已登录用户重定向
        if (is_logged_in()) {
            redirect('/');
        }
        
        // 检查是否开放注册
        if (getenv('ENABLE_REGISTER') !== '1') {
            $_SESSION['login_error'] = '系统暂未开放注册';
            redirect('/login');
            return;
        }
        
        $this->view('auth/register', [
            'title' => '注册',
            'errors' => $_SESSION['register_errors'] ?? [],
            'old' => $_SESSION['old_input'] ?? []
        ]);
        
        unset($_SESSION['register_errors']);
    }
    
    /**
     * 处理注册
     */
    public function register(): void {
        // 验证 CSRF
        if (!$this->validateCsrfToken()) {
            redirect('/register');
            return;
        }
        
        $account = $this->post('account');
        $nickname = $this->post('nickname');
        $password = $this->post('password');
        $passwordConfirmation = $this->post('password_confirmation');
        $verifyCode = $this->post('verify_code');
        $agreeTerms = $this->post('agree_terms') === 'on';
        
        $errors = [];
        
        // 验证账号
        if (empty($account)) {
            $errors[] = '请输入手机号或邮箱';
        } elseif (filter_var($account, FILTER_VALIDATE_EMAIL)) {
            // 邮箱格式
            if (!$this->validateEmail($account)) {
                $errors[] = '邮箱格式不正确';
            }
        } else {
            // 手机号格式
            if (!$this->validatePhone($account)) {
                $errors[] = '手机号格式不正确';
            }
        }
        
        // 验证昵称
        if (empty($nickname)) {
            $errors[] = '请输入昵称';
        } elseif (strlen($nickname) < 2 || strlen($nickname) > 20) {
            $errors[] = '昵称长度应为 2-20 个字符';
        }
        
        // 验证密码
        $passwordErrors = $this->validatePassword($password);
        $errors = array_merge($errors, $passwordErrors);
        
        // 验证确认密码
        if ($password !== $passwordConfirmation) {
            $errors[] = '两次输入的密码不一致';
        }
        
        // 验证协议同意
        if (!$agreeTerms) {
            $errors[] = '请先阅读并同意用户协议和隐私政策';
        }
        
        // 验证码验证（仅手机号）
        if (!empty($verifyCode)) {
            if (strlen($verifyCode) !== 6) {
                $errors[] = '验证码格式不正确';
            }
        }
        
        // 检查账号是否已存在
        $db = Database::getInstance();
        $exists = false;
        
        if (filter_var($account, FILTER_VALIDATE_EMAIL)) {
            $exists = $db->fetch('SELECT id FROM users WHERE email = ?', [$account]) !== null;
        } else {
            $exists = $db->fetch('SELECT id FROM users WHERE phone = ?', [$account]) !== null;
        }
        
        if ($exists) {
            $errors[] = '该账号已被注册';
        }
        
        // 有错误则返回
        if (!empty($errors)) {
            $_SESSION['register_errors'] = $errors;
            $_SESSION['old_input'] = [
                'account' => $account,
                'nickname' => $nickname
            ];
            redirect('/register');
            return;
        }
        
        // 创建用户
        try {
            $userId = $db->insert('users', [
                'phone' => filter_var($account, FILTER_VALIDATE_EMAIL) ? null : $account,
                'email' => filter_var($account, FILTER_VALIDATE_EMAIL) ? $account : null,
                'nickname' => $nickname,
                'password_hash' => generate_password_hash($password),
                'phone_verified_at' => filter_var($account, FILTER_VALIDATE_EMAIL) ? null : date('Y-m-d H:i:s'),
            ]);
            
            if ($userId) {
                // 自动登录
                $user = $db->fetch('SELECT * FROM users WHERE id = ?', [$userId]);
                $this->loginUser($user);
                
                // 清除旧输入
                unset($_SESSION['old_input']);
                
                redirect('/');
            } else {
                throw new \Exception('注册失败');
            }
        } catch (\Exception $e) {
            $_SESSION['register_errors'] = ['注册失败，请重试'];
            $_SESSION['old_input'] = [
                'account' => $account,
                'nickname' => $nickname
            ];
            redirect('/register');
        }
    }
    
    /**
     * 登出
     */
    public function logout(): void {
        if (is_logged_in()) {
            $userId = $_SESSION['user_id'];
            
            // 记录登出日志
            $db = Database::getInstance();
            $db->insert('operation_logs', [
                'user_id' => $userId,
                'action' => 'user_logout',
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
                'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
            ]);
            
            // 清除 Remember Me Cookie
            setcookie('remember_token', '', time() - 3600, '/');
            
            // 清除 Session
            session_destroy();
            session_start(); // 重新启动 session 以清除
            
            // 清除 Session 数据
            $_SESSION = [];
        }
        
        redirect('/');
    }
    
    /**
     * 发送验证码
     */
    public function sendVerificationCode(): void {
        $this->requireCsrfToken();
        
        $account = $this->post('account');
        
        if (empty($account)) {
            $this->error('请输入手机号或邮箱');
            return;
        }
        
        // 生成验证码
        $code = generate_verification_code(6);
        
        // 保存到数据库
        $db = Database::getInstance();
        $db->insert('verification_codes', [
            'phone' => filter_var($account, FILTER_VALIDATE_EMAIL) ? null : $account,
            'email' => filter_var($account, FILTER_VALIDATE_EMAIL) ? $account : null,
            'code' => generate_password_hash($code), // 加密存储
            'type' => 'register',
            'expires_at' => date('Y-m-d H:i:s', strtotime('+10 minutes')),
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
        ]);
        
        // TODO: 实际发送验证码
        // 手机号：调用短信 API
        // 邮箱：调用邮件 API
        
        $this->success(null, '验证码已发送（演示环境请查看控制台）');
    }
    
    /**
     * 显示重置密码页面
     */
    public function showResetPassword(): void {
        $this->view('auth/reset-password', [
            'title' => '重置密码'
        ]);
    }
    
    /**
     * 处理重置密码
     */
    public function resetPassword(): void {
        $this->requireCsrfToken();
        
        $account = $this->post('account');
        $verifyCode = $this->post('verify_code');
        $newPassword = $this->post('password');
        
        // TODO: 实现重置密码逻辑
        $this->error('功能开发中');
    }
    
    /**
     * 用户登录
     */
    private function loginUser(array $user, bool $remember = false): void {
        // 设置 Session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_nickname'] = $user['nickname'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user'] = [
            'id' => $user['id'],
            'email' => $user['email'],
            'nickname' => $user['nickname'],
            'role' => $user['role']
        ];
        $_SESSION['user_avatar'] = $user['avatar'] ?? null;
        
        // 更新最后登录时间
        $db = Database::getInstance();
        $db->update('users', [
            'last_login_at' => date('Y-m-d H:i:s'),
            'last_login_ip' => $_SERVER['REMOTE_ADDR'] ?? null,
            'failed_login_attempts' => 0,
            'locked_until' => null,
            'is_locked' => 0,
        ], 'id = ?', [$user['id']]);
        
        // 设置 Remember Me Cookie
        if ($remember) {
            $token = bin2hex(random_bytes(32));
            $db->update('users', [
                'remember_token' => $token
            ], 'id = ?', [$user['id']]);
            
            setcookie('remember_token', $token, time() + 7 * 24 * 60 * 60, '/');
        }
    }

    public function validateCsrfTokenPublic(): bool {
        return $this->validateCsrfToken();
    }
}
