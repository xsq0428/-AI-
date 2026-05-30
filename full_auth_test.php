<?php
session_start();
error_reporting(-1);
ini_set('display_errors', 1);

require_once __DIR__ . '/vendor/autoload.php';
Dotenv\Dotenv::createImmutable(__DIR__)->load();

// 模拟登录请求
$_SESSION['csrf_token'] = 'test123';
$_POST = [
    '_token' => 'test123',
    'account' => 'admin@exam.com',
    'password' => 'admin123'
];

$controller = new \App\Controllers\AuthController();

echo "<pre>";
echo "1. Validate CSRF: " . ($controller->validateCsrfTokenPublic() ? 'PASS' : 'FAIL') . "\n";

// 模拟 login() 方法的前几步
$account = $controller->post('account');
$password = $controller->post('password');

echo "2. Account: $account\n";
echo "3. Password: $password\n";
echo "4. Empty check: " . (empty($account) || empty($password) ? 'EMPTY' : 'OK') . "\n";
echo "</pre>";
