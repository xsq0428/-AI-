<?php
/**
 * 管理员控制器
 * 
 * 处理机构管理后台相关功能
 */

namespace App\Controllers;

use App\Helpers\Database;

class AdminController extends Controller {
    private $db;
    
    public function __construct() {
        parent::__construct();
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * 管理员权限检查
     */
    protected function requireAdmin(): bool {
        if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'admin') {
            redirect('/login');
            return false;
        }
        return true;
    }
    
    /**
     * 后台首页
     */
    public function dashboard(): void {
        if (!$this->requireAdmin()) return;
        
        try {
            // 统计数据
            $stats = [];
            
            // 用户总数
            $stmt = $this->db->query("SELECT COUNT(*) as count FROM users WHERE role = 'student'");
            $stats['total_students'] = $stmt->fetch()['count'];
            
            // 题目总数
            $stmt = $this->db->query("SELECT COUNT(*) as count FROM questions");
            $stats['total_questions'] = $stmt->fetch()['count'];
            
            // 考试记录数
            $stmt = $this->db->query("SELECT COUNT(*) as count FROM exam_records");
            $stats['total_exams'] = $stmt->fetch()['count'];
            
            // 今日新增用户
            $stmt = $this->db->query("SELECT COUNT(*) as count FROM users WHERE DATE(created_at) = CURDATE()");
            $stats['today_new_users'] = $stmt->fetch()['count'];
            
            // 最近活跃用户
            $stmt = $this->db->query("
                SELECT id, nickname, email, last_login_at 
                FROM users 
                WHERE role = 'student' AND last_login_at IS NOT NULL
                ORDER BY last_login_at DESC 
                LIMIT 5
            ");
            $stats['recent_active_users'] = $stmt->fetchAll();
            
            // 章节统计
            $stmt = $this->db->query("
                SELECT c.name, COUNT(q.id) as question_count 
                FROM chapters c 
                LEFT JOIN questions q ON q.chapter_id = c.id 
                GROUP BY c.id, c.name 
                ORDER BY c.sort_order
            ");
            $stats['chapters'] = $stmt->fetchAll();
            
            $this->view('admin/dashboard', [
                'title' => '管理后台',
                'stats' => $stats
            ]);
            
        } catch (\PDOException $e) {
            $this->renderError('数据库错误：' . $e->getMessage());
        }
    }
    
    /**
     * 学员管理列表
     */
    public function students(): void {
        if (!$this->requireAdmin()) return;
        
        try {
            $page = max(1, (int)($_GET['page'] ?? 1));
            $limit = 20;
            $offset = ($page - 1) * $limit;
            
            // 获取学员列表
            $stmt = $this->db->prepare("
                SELECT id, nickname, email, phone, role, created_at, last_login_at, is_locked
                FROM users 
                WHERE role = 'student'
                ORDER BY created_at DESC 
                LIMIT :limit OFFSET :offset
            ");
            $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
            $stmt->execute();
            $students = $stmt->fetchAll();
            
            // 总数
            $stmt = $this->db->query("SELECT COUNT(*) as count FROM users WHERE role = 'student'");
            $total = $stmt->fetch()['count'];
            $totalPages = ceil($total / $limit);
            
            $this->view('admin/students', [
                'title' => '学员管理',
                'students' => $students,
                'pagination' => [
                    'current' => $page,
                    'total' => $totalPages,
                    'total' => $total
                ]
            ]);
            
        } catch (\PDOException $e) {
            $this->renderError('数据库错误：' . $e->getMessage());
        }
    }
    
    /**
     * 题库管理
     */
    public function questions(): void {
        if (!$this->requireAdmin()) return;
        
        try {
            $chapterId = $_GET['chapter'] ?? null;
            $search = $_GET['search'] ?? '';
            
            $sql = "SELECT q.*, c.name as chapter_name 
                    FROM questions q 
                    LEFT JOIN chapters c ON q.chapter_id = c.id 
                    WHERE 1=1";
            $params = [];
            
            if ($chapterId) {
                $sql .= " AND q.chapter_id = :chapter_id";
                $params[':chapter_id'] = $chapterId;
            }
            
            if ($search) {
                $sql .= " AND q.question_text LIKE :search";
                $params[':search'] = "%$search%";
            }
            
            $sql .= " ORDER BY q.chapter_id, q.id DESC LIMIT 50";
            
            $stmt = $this->db->prepare($sql);
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            $stmt->execute();
            $questions = $stmt->fetchAll();
            
            // 章节列表
            $stmt = $this->db->query("SELECT * FROM chapters ORDER BY sort_order");
            $chapters = $stmt->fetchAll();
            
            $this->view('admin/questions', [
                'title' => '题库管理',
                'questions' => $questions,
                'chapters' => $chapters,
                'filters' => [
                    'chapter' => $chapterId,
                    'search' => $search
                ]
            ]);
            
        } catch (\PDOException $e) {
            $this->renderError('数据库错误：' . $e->getMessage());
        }
    }
    
    /**
     * 创建题目页面
     */
    public function createQuestion(): void {
        if (!$this->requireAdmin()) return;
        
        $stmt = $this->db->query("SELECT * FROM chapters ORDER BY sort_order");
        $chapters = $stmt->fetchAll();
        
        $this->view('admin/question-form', [
            'title' => '添加题目',
            'chapters' => $chapters,
            'question' => null
        ]);
    }
    
    /**
     * 编辑题目页面
     */
    public function editQuestion(int $id): void {
        if (!$this->requireAdmin()) return;
        
        $stmt = $this->db->prepare("SELECT * FROM questions WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $question = $stmt->fetch();
        
        if (!$question) {
            $this->renderError('题目不存在');
            return;
        }
        
        $stmt = $this->db->query("SELECT * FROM chapters ORDER BY sort_order");
        $chapters = $stmt->fetchAll();
        
        $this->view('admin/question-form', [
            'title' => '编辑题目',
            'chapters' => $chapters,
            'question' => $question
        ]);
    }
    
    /**
     * 考试记录管理
     */
    public function examRecords(): void {
        if (!$this->requireAdmin()) return;
        
        try {
            $stmt = $this->db->query("
                SELECT er.*, u.nickname as user_name, u.email
                FROM exam_records er
                LEFT JOIN users u ON er.user_id = u.id
                ORDER BY er.finished_at DESC
                LIMIT 50
            ");
            $records = $stmt->fetchAll();
            
            $this->view('admin/exam-records', [
                'title' => '考试记录',
                'records' => $records
            ]);
            
        } catch (\PDOException $e) {
            $this->renderError('数据库错误：' . $e->getMessage());
        }
    }
    
    /**
     * 查看学员详情
     */
    public function showStudent(int $id): void {
        if (!$this->requireAdmin()) return;
        
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = :id AND role = 'student'");
        $stmt->execute([':id' => $id]);
        $student = $stmt->fetch();
        
        if (!$student) {
            $this->renderError('学员不存在');
            return;
        }
        
        $this->view('admin/student-detail', ['student' => $student, 'title' => '学员详情']);
    }
    
    /**
     * 数据统计
     */
    public function statistics(): void {
        if (!$this->requireAdmin()) return;
        
        try {
            $stats = [];
            
            // 用户增长趋势（最近 7 天）
            $stmt = $this->db->query("
                SELECT DATE(created_at) as date, COUNT(*) as count 
                FROM users 
                WHERE role = 'student' AND created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
                GROUP BY DATE(created_at)
                ORDER BY date
            ");
            $stats['user_growth'] = $stmt->fetchAll();
            
            // 考试通过率
            $stmt = $this->db->query("
                SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN score >= 90 THEN 1 ELSE 0 END) as passed
                FROM exam_records
            ");
            $examStats = $stmt->fetch();
            $stats['pass_rate'] = $examStats['total'] > 0 
                ? round(($examStats['passed'] / $examStats['total']) * 100, 2) 
                : 0;
            $stats['total_exams'] = $examStats['total'];
            $stats['passed_exams'] = $examStats['passed'];
            
            // 热门错题
            $stmt = $this->db->query("
                SELECT q.question_text, q.id, COUNT(wq.id) as wrong_count
                FROM wrong_questions wq
                JOIN questions q ON wq.question_id = q.id
                GROUP BY wq.question_id
                ORDER BY wrong_count DESC
                LIMIT 10
            ");
            $stats['top_wrong_questions'] = $stmt->fetchAll();
            
            $this->view('admin/statistics', [
                'title' => '数据统计',
                'stats' => $stats
            ]);
            
        } catch (\PDOException $e) {
            $this->renderError('数据库错误：' . $e->getMessage());
        }
    }
    
    /**
     * 渲染错误页面
     */
    private function renderError(string $message): void {
        http_response_code(500);
        $this->view('errors/500', ['message' => $message]);
    }
}
