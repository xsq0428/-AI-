<?php
namespace App\Controllers;

use App\Helpers\Database;

class DebugAuthController extends Controller {
    public function testLogin(): void {
        // 输出调试信息
        echo "<pre>";
        echo "=== 登录调试 ===\n\n";
        
        echo "1. Session 状态:\n";
        echo "   Session ID: " . session_id() . "\n";
        echo "   Session Status: " . session_status() . "\n";
        echo "   _SESSION: " . print_r($_SESSION, true) . "\n";
        
        echo "2. POST 数据:\n";
        echo "   _POST: " . print_r($_POST, true) . "\n";
        echo "   _token from POST: " . ($_POST['_token'] ?? 'none') . "\n";
        
        echo "3. CSRF Token:\n";
        echo "   csrf_token(): " . csrf_token() . "\n";
        echo "   Match: " . (($_POST['_token'] ?? '') === csrf_token() ? 'YES' : 'NO') . "\n";
        
        echo "4. post() 方法:\n";
        echo "   \$this->post('_token'): " . $this->post('_token') . "\n";
        echo "   validateCsrfToken(): " . ($this->validateCsrfToken() ? 'true' : 'false') . "\n";
        
        echo "</pre>";
    }
}
