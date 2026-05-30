<?php
/**
 * 考试记录数据模型
 */

namespace App\Models;

use App\Helpers\Database;

class ExamRecord {
    private Database $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * 创建考试记录
     */
    public function create(int $userId, array $questionIds, array $userAnswers, 
                           int $correctCount, int $timeSpent, string $ipAddress = null, 
                           string $userAgent = null): int {
        $score = ($correctCount / 100) * 100;
        $passed = $score >= 90 ? 1 : 0;
        
        return $this->db->insert('exam_records', [
            'user_id' => $userId,
            'score' => $score,
            'total_questions' => 100,
            'correct_count' => $correctCount,
            'wrong_count' => 100 - $correctCount,
            'time_spent' => $timeSpent,
            'question_ids' => json_encode($questionIds, JSON_UNESCAPED_UNICODE),
            'user_answers' => json_encode($userAnswers, JSON_UNESCAPED_UNICODE),
            'passed' => $passed,
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
        ]);
    }
    
    /**
     * 获取考试记录
     */
    public function getById(int $id): ?array {
        $record = $this->db->fetch('SELECT * FROM exam_records WHERE id = ?', [$id]);
        
        if ($record) {
            $record['question_ids'] = json_decode($record['question_ids'], true) ?? [];
            $record['user_answers'] = json_decode($record['user_answers'], true) ?? [];
            $record['chapter_stats'] = !empty($record['chapter_stats']) ? json_decode($record['chapter_stats'], true) : null;
        }
        
        return $record;
    }
    
    /**
     * 获取用户的考试历史
     */
    public function getByUser(int $userId, int $limit = 10, int $offset = 0): array {
        return $this->db->fetchAll(
            'SELECT id, score, correct_count, total_questions, time_spent, passed, created_at
             FROM exam_records
             WHERE user_id = ?
             ORDER BY created_at DESC
             LIMIT ? OFFSET ?',
            [$userId, $limit, $offset]
        );
    }
    
    /**
     * 获取用户最高分
     */
    public function getBestScore(int $userId): float {
        $result = $this->db->fetch(
            'SELECT MAX(score) as best FROM exam_records WHERE user_id = ?',
            [$userId]
        );
        return (float) ($result['best'] ?? 0);
    }
    
    /**
     * 获取用户考试次数
     */
    public function getCount(int $userId): int {
        $result = $this->db->fetch(
            'SELECT COUNT(*) as count FROM exam_records WHERE user_id = ?',
            [$userId]
        );
        return (int) ($result['count'] ?? 0);
    }
    
    /**
     * 获取用户通过率
     */
    public function getPassRate(int $userId): float {
        $total = $this->getCount($userId);
        if ($total === 0) {
            return 0;
        }
        
        $result = $this->db->fetch(
            'SELECT COUNT(*) as passed FROM exam_records WHERE user_id = ? AND passed = 1',
            [$userId]
        );
        $passed = (int) ($result['passed'] ?? 0);
        
        return round(($passed / $total) * 100, 1);
    }
    
    /**
     * 获取最近一次考试
     */
    public function getLatest(int $userId): ?array {
        return $this->db->fetch(
            'SELECT * FROM exam_records 
             WHERE user_id = ? 
             ORDER BY created_at DESC 
             LIMIT 1',
            [$userId]
        );
    }
    
    /**
     * 获取用户平均正确率
     */
    public function getAverageAccuracy(int $userId): float {
        $result = $this->db->fetch(
            'SELECT AVG(correct_count * 1.0 / total_questions * 100) as accuracy
             FROM exam_records
             WHERE user_id = ?',
            [$userId]
        );
        return round((float) ($result['accuracy'] ?? 0), 1);
    }
}
