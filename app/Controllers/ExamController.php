<?php
/**
 * 考试控制器
 * 
 * 处理模拟考试、成绩计算、考试历史等功能
 */

namespace App\Controllers;

use App\Models\Question;
use App\Models\ExamRecord;

class ExamController extends Controller {
    private Question $questionModel;
    private ExamRecord $examModel;
    
    public function __construct() {
        parent::__construct();
        $this->questionModel = new Question();
        $this->examModel = new ExamRecord();
    }
    
    /**
     * 模拟考试首页
     */
    public function index(): void {
        require_auth();
        
        $userId = $_SESSION['user_id'];
        
        // 获取考试统计
        $totalExams = $this->examModel->getCount($userId);
        $bestScore = $this->examModel->getBestScore($userId);
        $passRate = $this->examModel->getPassRate($userId);
        
        // 获取最近 5 次考试记录
        $recentExams = $this->examModel->getByUser($userId, 5, 0);
        
        $this->view('exam/index', [
            'title' => '模拟考试',
            'totalExams' => $totalExams,
            'bestScore' => $bestScore,
            'passRate' => $passRate,
            'recentExams' => $recentExams,
        ]);
    }
    
    /**
     * 开始考试
     */
    public function startExam(): void {
        require_auth();
        
        // 生成考试 session ID
        $sessionId = 'exam_' . time() . '_' . $_SESSION['user_id'];
        $_SESSION['current_exam'] = $sessionId;
        
        // 随机获取 100 道题
        $questions = $this->questionModel->getRandom(100);
        
        if (count($questions) < 100) {
            $_SESSION['error'] = '题库数量不足，无法开始考试';
            redirect('/exam');
        }
        
        // 存储题目 ID 到 Session
        $_SESSION['exam_questions_' . $sessionId] = $questions;
        $_SESSION['exam_start_time_' . $sessionId] = time();
        $_SESSION['exam_answers_' . $sessionId] = [];
        
        // 重定向到第一题
        redirect("/exam/question/{$questions[0]['id']}");
    }
    
    /**
     * 考试答题页面
     */
    public function examQuestion(int $questionId): void {
        require_auth();
        
        $sessionId = $_SESSION['current_exam'] ?? null;
        
        if (!$sessionId || !isset($_SESSION['exam_questions_' . $sessionId])) {
            $_SESSION['error'] = '考试信息已过期，请重新开始考试';
            redirect('/exam');
        }
        
        $questions = $_SESSION['exam_questions_' . $sessionId];
        
        // 查找当前题目在列表中的位置
        $currentIndex = 0;
        foreach ($questions as $index => $q) {
            if ($q['id'] === $questionId) {
                $currentIndex = $index;
                break;
            }
        }
        
        $question = $this->questionModel->getDetail($questionId);
        if (!$question) {
            http_response_code(404);
            redirect('/exam');
        }
        
        // 计算剩余时间
        $startTime = $_SESSION['exam_start_time_' . $sessionId];
        $elapsedTime = time() - $startTime;
        $remainingTime = (45 * 60) - $elapsedTime; // 45 分钟
        
        if ($remainingTime <= 0) {
            // 时间到，自动交卷
            $this->submitExam();
            return;
        }
        
        $this->view('exam/question', [
            'question' => $question,
            'currentPosition' => $currentIndex + 1,
            'totalQuestions' => 100,
            'remainingTime' => $remainingTime,
            'sessionId' => $sessionId,
            'isExamMode' => true,
            'title' => '模拟考试',
        ], '');
    }
    
    /**
     * 提交答案（不立即显示结果）
     */
    public function submitExamAnswer(): void {
        require_auth();
        
        $this->requireCsrfToken();
        
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) {
            $this->error('无效请求');
            return;
        }
        
        $sessionId = $_SESSION['current_exam'] ?? null;
        if (!$sessionId) {
            $this->error('考试不存在');
            return;
        }
        
        $questionId = (int) ($input['question_id'] ?? 0);
        $answer = strtoupper(trim($input['answer'] ?? ''));
        
        if ($questionId <= 0 || empty($answer)) {
            $this->error('参数错误');
            return;
        }
        
        // 记录答案
        if (!isset($_SESSION['exam_answers_' . $sessionId])) {
            $_SESSION['exam_answers_' . $sessionId] = [];
        }
        
        $_SESSION['exam_answers_' . $sessionId][$questionId] = $answer;
        
        $this->success([
            'message' => '答案已保存'
        ]);
    }
    
    /**
     * 提交考试
     */
    public function submitExam(): void {
        require_auth();
        
        $sessionId = $_SESSION['current_exam'] ?? null;
        
        if (!$sessionId || !isset($_SESSION['exam_questions_' . $sessionId])) {
            $_SESSION['error'] = '考试信息不存在';
            redirect('/exam');
        }
        
        $userId = $_SESSION['user_id'];
        $questions = $_SESSION['exam_questions_' . $sessionId];
        $userAnswers = $_SESSION['exam_answers_' . $sessionId] ?? [];
        
        // 计算成绩
        $correctCount = 0;
        foreach ($questions as $q) {
            $userAnswer = $userAnswers[$q['id']] ?? null;
            if ($userAnswer && strtoupper($userAnswer) === strtoupper($q['correct_answer'])) {
                $correctCount++;
            }
        }
        
        // 计算用时
        $startTime = $_SESSION['exam_start_time_' . $sessionId];
        $timeSpent = time() - $startTime;
        
        // 计算各章节正确率
        $chapterStats = $this->calculateChapterStats($questions, $userAnswers);
        
        // 创建考试记录
        $examId = $this->examModel->create(
            $userId,
            array_column($questions, 'id'),
            $userAnswers,
            $correctCount,
            $timeSpent,
            $_SERVER['REMOTE_ADDR'] ?? null,
            $_SERVER['HTTP_USER_AGENT'] ?? null
        );
        
        // 更新章节统计
        $this->examModel->updateChapterStats($examId, $chapterStats);
        
        // 清除 Session
        unset($_SESSION['exam_questions_' . $sessionId]);
        unset($_SESSION['exam_answers_' . $sessionId]);
        unset($_SESSION['exam_start_time_' . $sessionId]);
        unset($_SESSION['current_exam']);
        
        // 记录错题
        foreach ($questions as $q) {
            $userAnswer = $userAnswers[$q['id']] ?? null;
            if (!$userAnswer || strtoupper($userAnswer) !== strtoupper($q['correct_answer'])) {
                $this->addToWrongQuestions($userId, $q['id']);
            }
        }
        
        // 重定向到成绩页面
        redirect("/exam/result/{$examId}");
    }
    
    /**
     * 显示考试结果
     */
    public function showResult(int $examId): void {
        require_auth();
        
        $examRecord = $this->examModel->getById($examId);
        
        if (!$examRecord) {
            http_response_code(404);
            redirect('/exam');
        }
        
        // 验证用户权限
        if ($examRecord['user_id'] !== $_SESSION['user_id']) {
            redirect('/exam');
        }
        
        // 获取题目详情
        $questionIds = $examRecord['question_ids'];
        $questions = [];
        foreach ($questionIds as $qId) {
            $q = $this->questionModel->getDetail($qId);
            if ($q) {
                $questions[] = $q;
            }
        }
        
        $this->view('exam/result', [
            'exam' => $examRecord,
            'questions' => $questions,
            'passed' => $examRecord['passed'],
            'score' => $examRecord['score'],
            'title' => '考试结果',
        ]);
    }
    
    /**
     * 考试历史
     */
    public function history(): void {
        require_auth();
        
        $page = (int) ($_GET['page'] ?? 1);
        $pageSize = 10;
        $offset = ($page - 1) * $pageSize;
        
        $userId = $_SESSION['user_id'];
        $exams = $this->examModel->getByUser($userId, $pageSize, $offset);
        $totalCount = $this->examModel->getCount($userId);
        $totalPages = ceil($totalCount / $pageSize);
        
        $this->view('exam/history', [
            'exams' => $exams,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'title' => '考试历史',
        ]);
    }
    
    /**
     * 查看考试分析
     */
    public function showAnalysis(int $examId): void {
        require_auth();
        
        $examRecord = $this->examModel->getById($examId);
        
        if (!$examRecord) {
            http_response_code(404);
            redirect('/exam/history');
        }
        
        if ($examRecord['user_id'] !== $_SESSION['user_id']) {
            redirect('/exam/history');
        }
        
        // 获取详细答题情况
        $questions = [];
        foreach ($examRecord['question_ids'] as $idx => $qId) {
            $q = $this->questionModel->getDetail($qId);
            if ($q) {
                $q['user_answer'] = $examRecord['user_answers'][$idx] ?? null;
                $q['is_correct'] = strtoupper($examRecord['user_answers'][$idx] ?? '') === strtoupper($q['correct_answer']);
                $questions[] = $q;
            }
        }
        
        $this->view('exam/analysis', [
            'exam' => $examRecord,
            'questions' => $questions,
            'title' => '考试分析',
        ]);
    }
    
    /**
     * 计算各章节正确率
     */
    private function calculateChapterStats(array $questions, array $userAnswers): array {
        $chapterStats = [];
        $correctCounters = [];
        
        // 按章节分组统计
        foreach ($questions as $q) {
            $chapterId = $q['chapter_id'];
            $userAnswer = $userAnswers[$q['id']] ?? null;
            $isCorrect = $userAnswer && strtoupper($userAnswer) === strtoupper($q['correct_answer']);
            
            if (!isset($chapterStats[$chapterId])) {
                $chapterStats[$chapterId] = [
                    'chapter_id' => $chapterId,
                    'chapter_name' => $q['chapter_name'] ?? '未知',
                    'total' => 0,
                    'correct' => 0,
                ];
            }
            
            $chapterStats[$chapterId]['total']++;
            if ($isCorrect) {
                $chapterStats[$chapterId]['correct']++;
            }
        }
        
        return array_values($chapterStats);
    }
    
    /**
     * 添加到错题集
     */
    private function addToWrongQuestions(int $userId, int $questionId): void {
        $db = \App\Helpers\Database::getInstance();
        
        $db->query(
            'INSERT INTO wrong_questions (user_id, question_id, wrong_count, last_wrong_at)
             VALUES (?, ?, 1, NOW())
             ON DUPLICATE KEY UPDATE
                wrong_count = wrong_count + 1,
                last_wrong_at = NOW(),
                is_mastered = 0',
            [$userId, $questionId]
        );
    }
}
