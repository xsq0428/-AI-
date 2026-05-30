<?php
/**
 * 数据库辅助类
 * 
 * 提供 PDO 数据库连接的单例实现
 */

namespace App\Helpers;

use PDO;
use PDOException;
use PDOStatement;

class Database {
    private static ?Database $instance = null;
    private ?PDO $connection = null;
    
    /**
     * 私有构造函数（单例模式）
     */
    private function __construct() {
        $this->connect();
    }
    
    /**
     * 禁止克隆
     */
    private function __clone() {}
    
    /**
     * 禁止反序列化
     */
    public function __wakeup() {
        throw new Exception("Cannot unserialize singleton");
    }
    
    /**
     * 获取单例实例
     */
    public static function getInstance(): Database {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * 建立数据库连接
     */
    private function connect(): void {
        try {
            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
                getenv('DB_HOST') ?: 'localhost',
                getenv('DB_PORT') ?: '3306',
                getenv('DB_DATABASE') ?: 'driver_exam'
            );
            
            $this->connection = new PDO(
                $dsn,
                getenv('DB_USERNAME') ?: 'root',
                getenv('DB_PASSWORD') ?: '',
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );
        } catch (PDOException $e) {
            if (getenv('APP_DEBUG') === 'true') {
                throw $e;
            } else {
                throw new Exception('数据库连接失败');
            }
        }
    }
    
    /**
     * 获取 PDO 连接
     */
    public function getConnection(): PDO {
        if ($this->connection === null) {
            throw new Exception('Database connection not initialized');
        }
        return $this->connection;
    }
    
    /**
     * 执行查询，返回单行
     */
    public function fetch(string $sql, array $params = []): ?array {
        $stmt = $this->execute($sql, $params);
        $result = $stmt->fetch();
        return $result ?: null;
    }
    
    /**
     * 执行查询，返回多行
     */
    public function fetchAll(string $sql, array $params = []): array {
        $stmt = $this->execute($sql, $params);
        return $stmt->fetchAll();
    }
    
    /**
     * 执行查询，返回第一列
     */
    public function fetchColumn(string $sql, array $params = [], int $column = 0) {
        $stmt = $this->execute($sql, $params);
        return $stmt->fetchColumn($column);
    }
    
    /**
     * 执行 SQL 语句
     */
    public function execute(string $sql, array $params = []): PDOStatement {
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            $this->logError($e, $sql, $params);
            throw $e;
        }
    }
    
    /**
     * 执行 INSERT，返回插入的 ID
     */
    public function insert(string $table, array $data): int {
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        
        $sql = "INSERT INTO {$table} ({$columns}) VALUES ({$placeholders})";
        $this->execute($sql, array_values($data));
        
        return (int) $this->connection->lastInsertId();
    }
    
    /**
     * 执行 UPDATE
     */
    public function update(string $table, array $data, string $where, array $whereParams = []): int {
        $set = implode(' = ?, ', array_keys($data)) . ' = ?';
        $values = array_merge(array_values($data), $whereParams);
        
        $sql = "UPDATE {$table} SET {$set} WHERE {$where}";
        $stmt = $this->execute($sql, $values);
        
        return $stmt->rowCount();
    }
    
    /**
     * 执行 DELETE
     */
    public function delete(string $table, string $where, array $params = []): int {
        $sql = "DELETE FROM {$table} WHERE {$where}";
        $stmt = $this->execute($sql, $params);
        
        return $stmt->rowCount();
    }
    
    /**
     * 开启事务
     */
    public function beginTransaction(): void {
        $this->connection->beginTransaction();
    }
    
    /**
     * 提交事务
     */
    public function commit(): void {
        $this->connection->commit();
    }
    
    /**
     * 回滚事务
     */
    public function rollback(): void {
        $this->connection->rollBack();
    }
    
    /**
     * 记录错误日志
     */
    private function logError(PDOException $e, string $sql, array $params): void {
        error_log('Database error: ' . $e->getMessage());
        error_log('SQL: ' . $sql);
        error_log('Params: ' . json_encode($params));
    }
    
    /**
     * 关闭数据库连接
     */
    public function disconnect(): void {
        $this->connection = null;
    }
    
    /**
     * 析构函数
     */
    public function __destruct() {
        $this->disconnect();
    }
}
