<?php
/**
 * 练习控制器
 * 
 * 处理章节练习、答题、错题收集等功能
 */

namespace App\Controllers;

use App\Models\Question;

class PracticeController extends Controller {
    private Question $questionModel;
    
    public function __construct() {
        parent::__construct();
        $this->questionModel = new Question();
    }
    
    /**
     * 练习首页（章节列表）
     */
    public function index(): void {
        require_auth();
        $this->chapters();
    }
    
    /**
     * 显示章节列表
     */
    public function chapters(): void {
        require_auth();
        
        $chapters = $this->questionModel->getChapters();
        $userId = $_SESSION['user_id'];
        
        // 获取每个章节的学习进度
        foreach ($chapters as &$chapter) {
            $totalQuestions = $this->questionModel->getTotalCount($chapter['id']);
            $chapter['total_questions'] = $totalQuestions;
            
            // 获取用户进度
            $progress = $this->db->fetch(
                'SELECT completed_questions, correct_count, total_time_spent 
                 FROM learning_progress 
                 WHERE user_id = ? AND chapter_id = ?',
                [$userId, $chapter['id']]
            );
            
            if ($progress) {
                $chapter['progress'] = round(($progress['completed_questions'] / $totalQuestions) * 100);
                $chapter['completed_count'] = $progress['completed_questions'];
                if ($progress['completed_questions'] >= $totalQuestions) {
                    $chapter['completed'] = true;
                }
            } else {
                $chapter['progress'] = 0;
            }
        }
        
        // 统计数据
        $completedCount = 0;
        $inProgressCount = 0;
        $totalCorrect = 0;
        $totalCompleted = 0;
        
        foreach ($chapters as $chapter) {
            if (!empty($chapter['completed'])) {
                $completedCount++;
            } elseif ($chapter['progress'] > 0) {
                $inProgressCount++;
            }
            $totalCompleted += $chapter['progress'] ?? 0;
            $totalCompleted += $chapter['completed_count'] ?? 0;
        }
        
        $averageAccuracy = $totalCompleted > 0 ? round($totalCompleted / count($chapters)) : 0;
        
        $this->view('practice/chapters', [
            'title' => '章节练习',
            'chapters' => $chapters,
            'completedCount' => $completedCount,
            'inProgressCount' => $inProgressCount,
            'averageAccuracy' => $averageAccuracy,
        ], 'plain');
    }
    
    /**
     * 开始章节练习
     */
    public function chapterPractice(int $chapterId): void {
        require_auth();
        
        // 获取章节信息
        $chapter = $this->questionModel->getChapter($chapterId);
        if (!$chapter) {
            http_response_code(404);
            redirect('/practice');
        }
        
        // 获取该章节所有题目
        $questions = $this->questionModel->getByChapter($chapterId);
        $totalQuestions = count($questions);
        
        if ($totalQuestions === 0) {
            $_SESSION['error'] = '该章节暂无题目';
            redirect('/practice/chapters');
        }
        
        // 获取下一道未答题目，如果没有则从第一题开始
        $userId = $_SESSION['user_id'];
        $nextQuestion = $this->questionModel->getNextUnanswered($userId, $chapterId);
        
        if ($nextQuestion) {
            redirect("/practice/question/{$nextQuestion['id']}");
        } else {
            // 已答完所有题，从第一题开始复习
            redirect("/practice/question/{$questions[0]['id']}");
        }
    }
    
    /**
     * 获取题目并显示答题界面
     */
    public function getQuestion(int $questionId): void {
        require_auth();
        
        $question = $this->questionModel->getDetail($questionId);
        if (!$question) {
            http_response_code(404);
            redirect('/practice');
        }
        
        // 检查是否是章节第一题
        $isFirst = $this->questionModel->isFirstInChapter($questionId, $question['chapter_id']);
        
        $this->view('practice/question', [
            'question' => $question,
            'isFirstQuestion' => $isFirst,
            'title' => '在线练习',
        ], ''); // 不使用布局，使用自定义布局
    }
    
    /**
     * 提交答案
     */
    public function submitAnswer(): void {
        require_auth();
        
        $this->requireCsrfToken();
        
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) {
            $this->error('无效请求');
            return;
        }
        
        $questionId = (int) ($input['question_id'] ?? 0);
        $answer = strtoupper(trim($input['answer'] ?? ''));
        
        if ($questionId <= 0 || empty($answer)) {
            $this->error('参数错误');
            return;
        }
        
        // 检查答案
        $isCorrect = $this->questionModel->checkAnswer($questionId, $answer);
        
        // 记录答题历史
        $userId = $_SESSION['user_id'];
        $this->questionModel->recordAnswer($userId, $questionId, $answer, $isCorrect, 'chapter');
        
        // 如果是错题，加入错题集
        if (!$isCorrect) {
            $this->addToWrongQuestions($userId, $questionId);
        }
        
        // 获取完整题目信息（包含解析）
        $question = $this->questionModel->getDetail($questionId);
        
        // 获取下一题 ID
        $userId = $_SESSION['user_id'];
        $chapterId = $question['chapter_id'];
        $nextQuestion = $this->questionModel->getNextUnanswered($userId, $chapterId);
        $nextQuestionId = $nextQuestion['id'] ?? null;
        
        $this->success([
            'correct' => $isCorrect,
            'correct_answer' => $question['correct_answer'],
            'explanation' => $question['explanation'],
            'regulation' => $question['regulation'] ?? null,
            'next_question_id' => $nextQuestionId,
        ]);
    }
    
    /**
     * 下一题
     */
    public function nextQuestion(): void {
        require_auth();
        
        $questionId = (int) ($_GET['id'] ?? 0);
        $chapterId = (int) ($_GET['chapter_id'] ?? 0);
        
        if ($questionId <= 0 || $chapterId <= 0) {
            redirect('/practice');
            return;
        }
        
        $nextQuestion = $this->questionModel->getNextInChapter($questionId, $chapterId);
        
        if ($nextQuestion) {
            redirect("/practice/question/{$nextQuestion['id']}");
        } else {
            // 已是最后一题，显示完成提示
            $_SESSION['success'] = '本章节练习完成！';
            redirect("/practice/chapter/{$chapterId}");
        }
    }
    
    /**
     * 上一题
     */
    public function prevQuestion(): void {
        require_auth();
        
        $questionId = (int) ($_GET['id'] ?? 0);
        $chapterId = (int) ($_GET['chapter_id'] ?? 0);
        
        if ($questionId <= 0 || $chapterId <= 0) {
            redirect('/practice');
            return;
        }
        
        $prevQuestion = $this->questionModel->getPrevInChapter($questionId, $chapterId);
        
        if ($prevQuestion) {
            redirect("/practice/question/{$prevQuestion['id']}");
        } else {
            redirect("/practice/question/{$questionId}");
        }
    }
    
    /**
     * 添加到错题集
     */
    private function addToWrongQuestions(int $userId, int $questionId): void {
        $db = \App\Helpers\Database::getInstance();
        
        // 使用 INSERT ... ON DUPLICATE KEY UPDATE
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
