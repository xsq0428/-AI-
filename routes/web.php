<?php
/**
 * Web 路由定义
 * 
 * 注意：此文件会在 public/index.php 中被引用
 * Router 类已在 index.php 中定义
 * 请勿单独调用此文件
 */

if (!class_exists('Router')) {
    // 单独测试时加载 Router
    require_once __DIR__ . '/../public/index.php';
}

use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\PracticeController;
use App\Controllers\ExamController;
use App\Controllers\UserController;
use App\Controllers\AdminController;

// ==================== 公共路由 ====================

// 首页
Router::get('/', 'HomeController@index');
Router::get('/about', 'HomeController@about');

// 认证相关
Router::get('/login', 'AuthController@showLogin');
Router::post('/login', 'AuthController@login');
Router::get('/register', 'AuthController@showRegister');
Router::post('/register', 'AuthController@register');
Router::get('/logout', 'AuthController@logout');
Router::get('/verify-email', 'AuthController@showVerifyEmail');
Router::post('/verify-email', 'AuthController@verifyEmail');
Router::get('/reset-password', 'AuthController@showResetPassword');
Router::post('/reset-password', 'AuthController@resetPassword');

// 验证码
Router::post('/api/send-code', 'AuthController@sendVerificationCode');

// ==================== 练习模块 ====================

// 练习首页
Router::get('/practice', 'PracticeController@index');

// 章节练习
Router::get('/practice/chapters', 'PracticeController@chapters');
Router::get('/practice/chapter/{id}', 'PracticeController@chapterPractice');
Router::get('/practice/question/{id}', 'PracticeController@getQuestion');
Router::post('/practice/answer', 'PracticeController@submitAnswer');
Router::get('/practice/next-question', 'PracticeController@nextQuestion');
Router::get('/practice/prev-question', 'PracticeController@prevQuestion');

// ==================== 考试模块 ====================

// 模拟考试
Router::get('/exam', 'ExamController@index');
Router::get('/exam/start', 'ExamController@startExam');
Router::post('/exam/submit', 'ExamController@submitExam');
Router::get('/exam/result/{id}', 'ExamController@showResult');
Router::get('/exam/history', 'ExamController@history');
Router::get('/exam/analysis/{id}', 'ExamController@showAnalysis');

// ==================== 用户中心 ====================

// 个人中心
Router::get('/profile', 'UserController@profile');
Router::get('/profile/edit', 'UserController@showEdit');
Router::post('/profile/update', 'UserController@updateProfile');

// 错题集
Router::get('/profile/wrong-questions', 'UserController@wrongQuestions');
Router::post('/profile/wrong-questions/remove', 'UserController@removeWrongQuestion');
Router::post('/profile/wrong-questions/practice', 'UserController@practiceWrongQuestions');
Router::get('/profile/wrong-questions/export', 'UserController@exportWrongQuestions');

// 收藏夹
Router::get('/profile/favorites', 'UserController@favorites');
Router::post('/profile/favorites/toggle', 'UserController@toggleFavorite');
Router::post('/profile/favorites/remove', 'UserController@removeFavorite');

// 学习进度
Router::get('/api/progress', 'UserController@getProgress');
Router::get('/api/progress/stats', 'UserController@getStats');
Router::get('/profile/learning-stats', 'UserController@learningStats');

// ==================== 机构管理后台 ====================

// 后台首页
Router::get('/admin', 'AdminController@dashboard')->middleware('admin');

// 学员管理
Router::get('/admin/students', 'AdminController@students')->middleware('admin');
Router::get('/admin/students/{id}', 'AdminController@showStudent')->middleware('admin');
Router::post('/admin/students/import', 'AdminController@importStudents')->middleware('admin');
Router::post('/admin/students/export', 'AdminController@exportStudents')->middleware('admin');

// 题库管理
Router::get('/admin/questions', 'AdminController@questions')->middleware('admin');
Router::get('/admin/questions/create', 'AdminController@createQuestion')->middleware('admin');
Router::post('/admin/questions/store', 'AdminController@storeQuestion')->middleware('admin');
Router::get('/admin/questions/{id}/edit', 'AdminController@editQuestion')->middleware('admin');
Router::post('/admin/questions/{id}/update', 'AdminController@updateQuestion')->middleware('admin');
Router::post('/admin/questions/{id}/delete', 'AdminController@deleteQuestion')->middleware('admin');
Router::post('/admin/questions/import', 'AdminController@importQuestions')->middleware('admin');

// 数据统计
Router::get('/admin/statistics', 'AdminController@statistics')->middleware('admin');
Router::get('/admin/statistics/export', 'AdminController@exportStatistics')->middleware('admin');

// ==================== API 接口 ====================

// 题目 API
Router::get('/api/questions', 'ApiController@getQuestions')->middleware('api');
Router::get('/api/questions/{id}', 'ApiController@showQuestion')->middleware('api');
Router::get('/api/questions/random', 'ApiController@getRandomQuestions')->middleware('api');
Router::get('/api/questions/chapter/{id}', 'ApiController@getChapterQuestions')->middleware('api');

// 用户 API
Router::get('/api/user/info', 'ApiController@userInfo')->middleware('api');
Router::post('/api/user/avatar', 'ApiController@updateAvatar')->middleware('api');

// 统计 API
Router::get('/api/stats/overview', 'ApiController@overviewStats')->middleware('api');
Router::get('/api/stats/progress', 'ApiController@progressStats')->middleware('api');

// ==================== 静态资源 ====================

// 如果需要手动处理静态资源（通常由 Web 服务器处理）
// Router::get('/assets/{path}', 'AssetController@serve');
Router::get('/test-login', 'DebugAuthController@testLogin');
