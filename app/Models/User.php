<?php
/**
 * 用户模型
 */

namespace App\Models;

use App\Helpers\Database;

class User {
    private Database $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * 获取用户统计信息
     */
    public function getStats(int $userId): array {
        $result = $this->db->fetch(
            'SELECT COALESCE(SUM(completed_questions), 0) as total FROM learning_progress WHERE user_id = ?',
            [$userId]
        );
        $totalAnswers = (int) ($result['total'] ?? 0);
        
        $result = $this->db->fetch(
            'SELECT COALESCE(SUM(correct_count), 0) as correct, COALESCE(SUM(completed_questions), 0) as total 
             FROM learning_progress WHERE user_id = ?',
            [$userId]
        );
        $correct = (int) ($result['correct'] ?? 0);
        $accuracy = $totalAnswers > 0 ? round(($correct / $totalAnswers) * 100) : 0;
        
        $result = $this->db->fetch(
            'SELECT COUNT(*) as count FROM wrong_questions WHERE user_id = ? AND is_mastered = 0',
            [$userId]
        );
        $wrongCount = (int) ($result['count'] ?? 0);
        
        $result = $this->db->fetch(
            'SELECT COUNT(*) as count FROM favorites WHERE user_id = ?',
            [$userId]
        );
        $favoriteCount = (int) ($result['count'] ?? 0);
        
        $result = $this->db->fetch(
            'SELECT COUNT(DISTINCT DATE(last_practiced_at)) as days FROM learning_progress WHERE user_id = ?',
            [$userId]
        );
        $learningDays = (int) ($result['days'] ?? 0);
        
        return [
            'total_answers' => $totalAnswers,
            'accuracy' => $accuracy,
            'wrong_count' => $wrongCount,
            'bookmarks_count' => $favoriteCount,
            'learning_days' => $learningDays,
        ];
    }
    
    /**
     * 获取用户学习进度
     */
    public function getProgress(int $userId): array {
        $result = $this->db->fetch(
            'SELECT 
                COUNT(DISTINCT lp.chapter_id) as chapters_completed,
                COALESCE(SUM(lp.completed_questions), 0) as total_completed,
                COALESCE(SUM(lp.correct_count), 0) as total_correct
             FROM learning_progress lp
             WHERE lp.user_id = ?',
            [$userId]
        );
        
        return [
            'chapters_completed' => (int) ($result['chapters_completed'] ?? 0),
            'total_completed' => (int) ($result['total_completed'] ?? 0),
            'total_correct' => (int) ($result['total_correct'] ?? 0),
        ];
    }
    
    /**
     * 更新用户资料
     */
    public function update(int $userId, array $data): bool {
        return $this->db->update('users', $data, 'id = ?', [$userId]) > 0;
    }
    
    /**
     * 获取用户信息
     */
    public function getById(int $userId): ?array {
        return $this->db->fetch('SELECT * FROM users WHERE id = ?', [$userId]);
    }
}
