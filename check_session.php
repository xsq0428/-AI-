<?php
// 简单测试 Session 和登录
session_start();

// 模拟登录
$_SESSION['user_id'] = 2;
$_SESSION['user'] = [
    'id' => 2,
    'email' => 'admin@exam.com',
    'nickname' => '管理员',
    'role' => 'admin'
];
$_SESSION['user_nickname'] = '管理员';
$_SESSION['user_role'] = 'admin';

echo "Session 已设置\n";
echo "User ID: " . ($_SESSION['user_id'] ?? 'none') . "\n";
echo "User Nickname: " . ($_SESSION['user_nickname'] ?? 'none') . "\n";
echo "Is Logged In: " . (isset($_SESSION['user_id']) ? 'YES' : 'NO') . "\n";

// 测试函数
require_once __DIR__ . '/vendor/autoload.php';

echo "\nFunction test:\n";
echo "is_logged_in(): " . (is_logged_in() ? 'true' : 'false') . "\n";
