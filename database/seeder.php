<?php
/**
 * 题库数据导入脚本
 * 用于将 SQL 文件中的题目导入到数据库
 */

require_once __DIR__ . '/../vendor/autoload.php';
Dotenv\Dotenv::createImmutable(__DIR__ . '/..')->load();

require_once __DIR__ . '/../config/database.php';

class QuestionSeeder {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * 导入题库数据
     */
    public function import($sqlFile) {
        if (!file_exists($sqlFile)) {
            throw new Exception("SQL 文件不存在：$sqlFile");
        }
        
        $sql = file_get_contents($sqlFile);
        
        // 分割 SQL 语句
        $statements = $this->splitSqlStatements($sql);
        
        $imported = 0;
        $errors = 0;
        
        foreach ($statements as $statement) {
            $statement = trim($statement);
            if (empty($statement) || strpos($statement, '--') === 0) {
                continue;
            }
            
            try {
                $this->db->exec($statement);
                if (stripos($statement, 'INSERT INTO questions') !== false) {
                    $imported++;
                }
            } catch (PDOException $e) {
                // 忽略已存在的记录错误
                if (strpos($e->getMessage(), 'Duplicate') === false) {
                    echo "导入错误：" . $e->getMessage() . "\n";
                    $errors++;
                }
            }
        }
        
        return [
            'imported' => $imported,
            'errors' => $errors
        ];
    }
    
    /**
     * 分割 SQL 语句
     */
    private function splitSqlStatements($sql) {
        $statements = [];
        $current = '';
        $delimiter = ';';
        
        $lines = explode("\n", $sql);
        foreach ($lines as $line) {
            $trimmed = trim($line);
            
            // 跳过注释
            if (strpos($trimmed, '--') === 0 || strpos($trimmed, '/*') === 0) {
                continue;
            }
            
            // 检查 delimiter 变更
            if (stripos($trimmed, 'DELIMITER') === 0) {
                $delimiter = trim(substr($trimmed, 9));
                continue;
            }
            
            $current .= $line . "\n";
            
            // 检查语句结束
            if (substr(rtrim($trimmed), -strlen($delimiter)) === $delimiter) {
                $statement = substr($current, 0, -strlen($delimiter) - 1);
                $statements[] = $statement;
                $current = '';
            }
        }
        
        if (!empty($current)) {
            $statements[] = trim($current);
        }
        
        return $statements;
    }
    
    /**
     * 验证导入结果
     */
    public function verify() {
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM questions");
        $total = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        $stmt = $this->db->query("
            SELECT c.name, COUNT(q.id) as count 
            FROM chapters c 
            LEFT JOIN questions q ON q.chapter_id = c.id 
            GROUP BY c.id, c.name 
            ORDER BY c.sort_order
        ");
        $chapters = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        return [
            'total_questions' => $total,
            'chapters' => $chapters
        ];
    }
}

// 执行导入
if (php_sapi_name() === 'cli') {
    echo "开始导入题库数据...\n";
    
    try {
        $seeder = new QuestionSeeder();
        $result = $seeder->import(__DIR__ . '/../database/seed_data.sql');
        
        echo "导入完成!\n";
        echo "新增题目：{$result['imported']} 道\n";
        if ($result['errors'] > 0) {
            echo "错误数：{$result['errors']}\n";
        }
        
        // 验证
        $verification = $seeder->verify();
        echo "\n验证结果:\n";
        echo "总题数：{$verification['total_questions']}\n";
        echo "\n章节分布:\n";
        foreach ($verification['chapters'] as $chapter) {
            echo "  - {$chapter['name']}: {$chapter['count']} 题\n";
        }
        
    } catch (Exception $e) {
        echo "导入失败：" . $e->getMessage() . "\n";
        exit(1);
    }
}
