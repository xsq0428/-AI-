<?php
// 模拟完整的登录流程调试
file_put_contents('/tmp/login_debug.log', "=== 登录调试开始 ===\n");

session_start();

// 模拟第一次请求（GET /login）
$_SESSION['csrf_token'] = 'abc123';
file_put_contents('/tmp/login_debug.log', "GET /login: CSRF = {$_SESSION['csrf_token']}\n", FILE_APPEND);
file_put_contents('/tmp/login_debug.log', "Session ID = " . session_id() . "\n", FILE_APPEND);

// 模拟第二次请求（POST /login）- 使用相同的 session ID
// 在真实情况下，浏览器会发送相同的 PHPSESSID cookie
session_id('abc123session'); // 设置相同的 session ID
session_start();

// 现在检查验证
$postToken = 'abc123';
$sessionToken = $_SESSION['csrf_token'] ?? null;

file_put_contents('/tmp/login_debug.log', "POST /login:\n", FILE_APPEND);
file_put_contents('/tmp/login_debug.log', "  POST Token = $postToken\n", FILE_APPEND);
file_put_contents('/tmp/login_debug.log', "  Session Token = $sessionToken\n", FILE_APPEND);
file_put_contents('/tmp/login_debug.log', "  Match = " . ($postToken === $sessionToken ? 'YES' : 'NO') . "\n", FILE_APPEND);

echo "调试日志已写入 /tmp/login_debug.log\n";
