<?php
/**
 * 首页控制器
 * 
 * 处理首页相关的请求
 */

namespace App\Controllers;

class HomeController extends Controller {
    /**
     * 首页
     */
    public function index(): void {
        $data = [
            'title' => '科目一在线考试系统 - 高效备考，一次通过',
            'user' => current_user(),
        ];
        
        $this->view('home/index', $data);
    }
    
    /**
     * 关于我们
     */
    public function about(): void {
        $data = [
            'title' => '关于我们 - 科目一在线考试系统',
        ];
        
        $this->view('home/about', $data);
    }
}
