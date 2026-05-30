<?php
session_start();
error_reporting(-1);
ini_set('display_errors', 1);

// Simulate CSRF token generation (like in login page)
$_SESSION['csrf_token'] = 'test_token_abc123';

$_POST = [
    '_token' => 'test_token_abc123',
    'account' => 'admin@exam.com',
    'password' => 'admin123'
];

require_once __DIR__ . '/vendor/autoload.php';

echo "Session CSRF: {$_SESSION['csrf_token']}\n";
echo "POST _token: {$_POST['_token']}\n";
echo "csrf_token(): " . csrf_token() . "\n";
echo "Match: " . ($_POST['_token'] === csrf_token() ? 'YES' : 'NO') . "\n";
