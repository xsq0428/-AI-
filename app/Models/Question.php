<?php

namespace App\Models;

use App\Helpers\Database;

class Question
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getChapters(): array
    {
        return $this->db->fetchAll('SELECT * FROM chapters ORDER BY id');
    }

    public function getChapter(int $id): ?array
    {
        return $this->db->fetch(
            'SELECT * FROM chapters WHERE id = ?',
            [$id]
        );
    }

    public function getByChapter(int $chapterId, int $limit = 50): array
    {
        return $this->db->fetchAll(
            'SELECT id, question_text, question_type FROM questions 
             WHERE chapter_id = ? AND is_active = 1 
             ORDER BY RAND() LIMIT ?',
            [$chapterId, $limit]
        );
    }

    public function getDetail(int $id): ?array
    {
        $question = $this->db->fetch(
            'SELECT q.*, c.name as chapter_name 
             FROM questions q 
             LEFT JOIN chapters c ON q.chapter_id = c.id 
             WHERE q.id = ? AND q.is_active = 1',
            [$id]
        );
        
        if (!$question) {
            return null;
        }
        
        $question['options'] = [];
        if (!empty($question['option_a'])) {
            $question['options']['A'] = $question['option_a'];
        }
        if (!empty($question['option_b'])) {
            $question['options']['B'] = $question['option_b'];
        }
        if (!empty($question['option_c'])) {
            $question['options']['C'] = $question['option_c'];
        }
        if (!empty($question['option_d'])) {
            $question['options']['D'] = $question['option_d'];
        }
        
        $question['score'] = 1;
        $question['question_number'] = $question['id'];
        
        return $question;
    }

    public function getNextUnanswered(int $userId, int $chapterId): ?array
    {
        $answered = $this->db->fetchAll(
            'SELECT question_id FROM answer_history WHERE user_id = ?',
            [$userId]
        );
        
        if (empty($answered)) {
            return $this->db->fetch(
                'SELECT id, question_text FROM questions 
                 WHERE chapter_id = ? AND is_active = 1 
                 ORDER BY RAND() LIMIT 1',
                [$chapterId]
            );
        }
        
        $answeredIds = array_column($answered, 'question_id');
        $placeholders = implode(',', array_fill(0, count($answeredIds), '?'));
        
        return $this->db->fetch(
            "SELECT id, question_text FROM questions 
             WHERE chapter_id = ? AND is_active = 1 AND id NOT IN ($placeholders)
             ORDER BY RAND() LIMIT 1",
            array_merge([$chapterId], $answeredIds)
        );
    }

    public function getById(int $id): ?array
    {
        return $this->db->fetch(
            'SELECT * FROM questions WHERE id = ? AND is_active = 1',
            [$id]
        );
    }

    public function checkAnswer(int $questionId, string $answer): bool
    {
        $question = $this->getById($questionId);
        if (!$question) {
            return false;
        }
        
        return strtoupper($question['correct_answer']) === strtoupper($answer);
    }
    
    public function recordAnswer(int $userId, int $questionId, string $answer, bool $isCorrect, string $type): void
    {
        $this->db->execute(
            'INSERT INTO answer_history (user_id, question_id, selected_answer, is_correct, question_type) 
             VALUES (?, ?, ?, ?, ?)',
            [$userId, $questionId, $answer, $isCorrect ? 1 : 0, $type]
        );
    }

    public function getTotalCount(int $chapterId): int
    {
        $result = $this->db->fetch(
            'SELECT COUNT(*) as count FROM questions WHERE chapter_id = ? AND is_active = 1',
            [$chapterId]
        );
        return (int) ($result['count'] ?? 0);
    }

    public function getNextInChapter(int $questionId, int $chapterId): ?array
    {
        return $this->db->fetch(
            'SELECT id, question_text FROM questions 
             WHERE chapter_id = ? AND is_active = 1 AND id > ?
             ORDER BY id ASC LIMIT 1',
            [$chapterId, $questionId]
        );
    }

    public function getPrevInChapter(int $questionId, int $chapterId): ?array
    {
        return $this->db->fetch(
            'SELECT id, question_text FROM questions 
             WHERE chapter_id = ? AND is_active = 1 AND id < ?
             ORDER BY id DESC LIMIT 1',
            [$chapterId, $questionId]
        );
    }

    public function isFirstInChapter(int $questionId, int $chapterId): bool
    {
        $first = $this->db->fetch(
            'SELECT id FROM questions 
             WHERE chapter_id = ? AND is_active = 1 
             ORDER BY id ASC LIMIT 1',
            [$chapterId]
        );
        return $first && $first['id'] == $questionId;
    }
}
