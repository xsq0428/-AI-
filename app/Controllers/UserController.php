<?php
/**
 * 用户中心控制器
 */

namespace App\Controllers;

use App\Models\User;
use App\Models\Question;
use App\Helpers\Database;

class UserController extends Controller {
    private User $userModel;
    private Question $questionModel;
    
    public function __construct() {
        parent::__construct();
        $this->userModel = new User();
        $this->questionModel = new Question();
    }
    
    /**
     * 用户中心首页
     */
    public function profile(): void {
        require_auth();
        
        $userId = $_SESSION['user_id'];
        $user = $this->userModel->getById($userId);
        $stats = $this->userModel->getStats($userId);
        
        // 获取最近错题
        $wrongQuestions = $this->questionModel->getUserWrongQuestions($userId, 5);
        
        // 获取最近收藏
        $bookmarks = $this->questionModel->getUserBookmarks($userId, 5);
        
        $this->view('user/profile', [
            'title' => '用户中心',
            'user' => $user,
            'stats' => $stats,
            'wrongQuestions' => $wrongQuestions,
            'bookmarks' => $bookmarks,
        ]);
    }
    
    /**
     * 显示编辑资料页面
     */
    public function showEdit(): void {
        require_auth();
        
        $userId = $_SESSION['user_id'];
        $user = $this->userModel->getById($userId);
        
        $this->view('user/edit', [
            'title' => '编辑资料',
            'user' => $user,
            'error' => $_SESSION['edit_error'] ?? null,
            'success' => $_SESSION['edit_success'] ?? null,
        ]);
        
        unset($_SESSION['edit_error']);
        unset($_SESSION['edit_success']);
    }
    
    /**
     * 更新用户资料
     */
    public function updateProfile(): void {
        require_auth();
        
        $this->requireCsrfToken();
        
        $username = trim($this->post('username') ?: '');
        $phone = trim($this->post('phone') ?: '');
        $drivingSchool = trim($this->post('driving_school') ?: '');
        
        $errors = [];
        
        if (empty($username)) {
            $errors['username'] = '用户名不能为空';
        }
        
        if (!empty($phone) && !preg_match('/^1[3-9]\d{9}$/', $phone)) {
            $errors['phone'] = '手机号格式不正确';
        }
        
        if (!empty($errors)) {
            $_SESSION['edit_error'] = reset($errors);
            redirect('/profile/edit');
            return;
        }
        
        $userId = $_SESSION['user_id'];
        $this->userModel->update($userId, [
            'username' => $username,
            'phone' => $phone,
            'driving_school' => $drivingSchool,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        
        $_SESSION['edit_success'] = '资料更新成功';
        $_SESSION['user_nickname'] = $username;
        $_SESSION['user']['nickname'] = $username;
        
        redirect('/profile/edit');
    }
    
    /**
     * 错题本
     */
    public function wrongQuestions(): void {
        require_auth();
        
        $userId = $_SESSION['user_id'];
        $page = max(1, (int) ($this->get('page') ?: 1));
        $pageSize = 20;
        $offset = ($page - 1) * $pageSize;
        
        // 获取错题列表
        $wrongQuestions = $this->questionModel->getUserWrongQuestions($userId, $pageSize);
        
        // 统计
        $r = $this->db->fetch('SELECT COUNT(*) as count FROM wrong_questions WHERE user_id = ? AND is_mastered = 0', [$userId]);
        $totalCount = (int) ($r['count'] ?? 0);
        
        $r = $this->db->fetch('SELECT COUNT(*) as count FROM wrong_questions WHERE user_id = ? AND is_mastered = 1', [$userId]);
        $masteredCount = (int) ($r['count'] ?? 0);
        
        $totalPages = ceil($totalCount / $pageSize);
        
        $this->view('user/wrong-questions', [
            'title' => '错题本',
            'questions' => $wrongQuestions,
            'currentPage' => $page,
            'totalPages' => max(1, $totalPages),
            'totalWrong' => $totalCount,
            'masteredCount' => $masteredCount,
        ]);
    }
    
    /**
     * 收藏夹
     */
    public function bookmarks(): void {
        require_auth();
        
        $userId = $_SESSION['user_id'];
        $page = max(1, (int) ($this->get('page') ?: 1));
        $pageSize = 20;
        
        $bookmarks = $this->questionModel->getUserBookmarks($userId, $pageSize);
        
        $this->view('user/favorites', [
            'title' => '收藏夹',
            'questions' => $bookmarks,
            'currentPage' => $page,
            'totalPages' => 1,
        ]);
    }
}
