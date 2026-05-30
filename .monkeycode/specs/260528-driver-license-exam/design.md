# 科目一在线考试系统 - 技术设计文档

Feature Name: driver-license-exam  
Updated: 2026-05-28

## Description

基于 PHP + MySQL 技术栈的科目一在线考试系统，包含学员练习端和机构管理后台。系统采用 MVC 架构，支持用户系统、题库管理、顺序练习、模拟考试、错题集、收藏夹和学习进度追踪等核心功能。前端采用响应式设计，适配手机和电脑端，提供现代化的 UI 体验。

## Architecture

```mermaid
graph TB
    subgraph Client["客户端层"]
        Browser[Web 浏览器<br/>手机/电脑]
        PWA[PWA 离线缓存]
    end
    
    subgraph Frontend["前端层"]
        HTML[HTML5 页面]
        CSS[Tailwind CSS<br/>样式库]
        JS[原生 JavaScript<br/>交互逻辑]
    end
    
    subgraph Backend["后端层 - PHP"]
        Router[路由控制器<br/>public/index.php]
        Auth[认证模块<br/>AuthController]
        Exam[考试模块<br/>ExamController]
        User[用户模块<br/>UserController]
        Admin[管理模块<br/>AdminController]
        API[RESTful API<br/>api/]
    end
    
    subgraph Database["数据层 - MySQL"]
        Users[(用户表<br/>users)]
        Questions[(题库表<br/>questions)]
        Records[(答题记录表<br/>user_records)]
        Progress[(学习进度表<br/>learning_progress)]
        Exams[(考试记录表<br/>exam_records)]
    end
    
    Browser -->|HTTPS| Frontend
    Frontend -->|AJAX| Backend
    Backend -->|PDO| Database
    PWA -.->|离线访问 |Frontend
```

### 架构说明

**分层架构**：
- **客户端层**：支持浏览器访问和 PWA 离线使用
- **前端层**：HTML5 + Tailwind CSS + 原生 JavaScript，无重型前端框架
- **后端层**：纯 PHP 8.0+ MVC 架构，轻量高效
- **数据层**：MySQL 8.0+ 关系型数据库，PDO 连接

**技术选型理由**：
- PHP 8.0+：性能优秀，部署简单，适合中小型项目
- MySQL：成熟稳定，支持复杂查询和事务
- Tailwind CSS：现代化 UI 框架，快速构建响应式界面
- 原生 JS：无需前端框架，加载速度快，适合内容型应用

## Components and Interfaces

### 1. 前端组件结构

```
public/assets/
├── css/
│   ├── app.css          # Tailwind 编译后样式
│   └── custom.css       # 自定义样式
├── js/
│   ├── app.js           # 全局应用逻辑
│   ├── practice.js      # 练习模块交互
│   ├── exam.js          # 模拟考试交互
│   └── utils.js         # 工具函数
├── images/              # 静态资源图片
└── icons/               # SVG 图标
```

### 2. 后端目录结构

```
project-root/
├── public/
│   ├── index.php        # 入口文件
│   ├── assets/          # 静态资源
│   └── .htaccess        # Apache 重写规则
├── app/
│   ├── Controllers/     # 控制器
│   │   ├── HomeController.php
│   │   ├── AuthController.php
│   │   ├── PracticeController.php
│   │   ├── ExamController.php
│   │   ├── UserController.php
│   │   └── AdminController.php
│   ├── Models/          # 数据模型
│   │   ├── User.php
│   │   ├── Question.php
│   │   ├── ExamRecord.php
│   │   └── LearningProgress.php
│   ├── Middleware/      # 中间件
│   │   ├── AuthMiddleware.php
│   │   └── AdminMiddleware.php
│   └── Helpers/         # 辅助函数
│       ├── Database.php
│       ├── Session.php
│       └── Validator.php
├── config/
│   ├── database.php     # 数据库配置
│   └── app.php          # 应用配置
├── database/
│   ├── schema.sql       # 数据库结构
│   └── seeds/           # 初始数据
├── templates/           # PHP 模板文件
│   ├── layouts/
│   │   ├── main.php     # 主布局
│   │   └── admin.php    # 后台布局
│   ├── partials/        # 局部模板
│   └── pages/           # 页面模板
└── .env.example         # 环境变量示例
```

### 3. 核心路由设计

```php
// public/index.php - 简单路由实现
$routes = [
    'GET /' => 'HomeController@index',
    'GET /login' => 'AuthController@showLogin',
    'POST /login' => 'AuthController@login',
    'GET /register' => 'AuthController@showRegister',
    'POST /register' => 'AuthController@register',
    'GET /logout' => 'AuthController@logout',
    
    // 练习模块
    'GET /practice' => 'PracticeController@index',
    'GET /practice/chapter/{id}' => 'PracticeController@chapter',
    'GET /practice/question/{id}' => 'PracticeController@question',
    'POST /practice/answer' => 'PracticeController@submitAnswer',
    
    // 模拟考试
    'GET /exam' => 'ExamController@index',
    'GET /exam/start' => 'ExamController@start',
    'POST /exam/submit' => 'ExamController@submit',
    'GET /exam/result/{id}' => 'ExamController@result',
    'GET /exam/history' => 'ExamController@history',
    
    // 个人中心
    'GET /profile' => 'UserController@profile',
    'GET /profile/wrong-questions' => 'UserController@wrongQuestions',
    'GET /profile/favorites' => 'UserController@favorites',
    'GET /api/progress' => 'UserController@progress',
    
    // 后台管理（需管理员权限）
    'GET /admin' => 'AdminController@dashboard',
    'GET /admin/students' => 'AdminController@students',
    'GET /admin/questions' => 'AdminController@questions',
    'POST /admin/questions/import' => 'AdminController@importQuestions',
];
```

## Data Models

### 1. 用户表 - users

```sql
CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    phone VARCHAR(20) UNIQUE,
    email VARCHAR(100) UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    nickname VARCHAR(50) NOT NULL,
    avatar VARCHAR(255) DEFAULT NULL,
    role ENUM('student', 'admin') DEFAULT 'student',
    institution_id INT UNSIGNED DEFAULT NULL,
    remember_token VARCHAR(100) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    last_login_at TIMESTAMP NULL DEFAULT NULL,
    
    INDEX idx_phone (phone),
    INDEX idx_email (email),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 2. 题库表 - questions

```sql
CREATE TABLE questions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    question_text TEXT NOT NULL,
    question_type ENUM('single_choice', 'true_false') NOT NULL,
    option_a VARCHAR(255) NOT NULL,
    option_b VARCHAR(255) NOT NULL,
    option_c VARCHAR(255) DEFAULT NULL,
    option_d VARCHAR(255) DEFAULT NULL,
    correct_answer VARCHAR(10) NOT NULL,
    explanation TEXT DEFAULT NULL,
    chapter_id INT UNSIGNED NOT NULL,
    knowledge_point VARCHAR(100) DEFAULT NULL,
    image_url VARCHAR(255) DEFAULT NULL,
    difficulty ENUM('easy', 'medium', 'hard') DEFAULT 'medium',
    is_active TINYINT(1) DEFAULT 1,
    version INT UNSIGNED DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_chapter (chapter_id),
    INDEX idx_type (question_type),
    INDEX idx_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 3. 章节表 - chapters

```sql
CREATE TABLE chapters (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT DEFAULT NULL,
    sort_order INT UNSIGNED DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_sort (sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 4. 答题记录表 - user_records

```sql
CREATE TABLE user_records (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    question_id INT UNSIGNED NOT NULL,
    user_answer VARCHAR(10) NOT NULL,
    is_correct TINYINT(1) NOT NULL,
    time_spent INT UNSIGNED DEFAULT NULL,
    practice_mode ENUM('chapter', 'mock_exam', 'wrong_questions') NOT NULL,
    session_id VARCHAR(100) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_question (question_id),
    INDEX idx_correct (is_correct),
    INDEX idx_practice_mode (practice_mode)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 5. 错题表 - wrong_questions

```sql
CREATE TABLE wrong_questions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    question_id INT UNSIGNED NOT NULL,
    wrong_count INT UNSIGNED DEFAULT 1,
    last_wrong_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_mastered TINYINT(1) DEFAULT 0,
    mastered_at TIMESTAMP NULL DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_question (user_id, question_id),
    INDEX idx_user (user_id),
    INDEX idx_mastered (is_mastered)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 6. 收藏表 - favorites

```sql
CREATE TABLE favorites (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    question_id INT UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_question (user_id, question_id),
    INDEX idx_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 7. 考试记录表 - exam_records

```sql
CREATE TABLE exam_records (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    score DECIMAL(5,2) NOT NULL,
    total_questions INT UNSIGNED NOT NULL DEFAULT 100,
    correct_count INT UNSIGNED NOT NULL,
    time_spent INT UNSIGNED NOT NULL,
    question_ids JSON NOT NULL,
    user_answers JSON NOT NULL,
    passed TINYINT(1) NOT NULL,
    chapter_stats JSON DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_score (score),
    INDEX idx_passed (passed),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 8. 学习进度表 - learning_progress

```sql
CREATE TABLE learning_progress (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    chapter_id INT UNSIGNED NOT NULL,
    completed_questions INT UNSIGNED DEFAULT 0,
    correct_count INT UNSIGNED DEFAULT 0,
    total_time_spent INT UNSIGNED DEFAULT 0,
    last_practiced_at TIMESTAMP NULL DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (chapter_id) REFERENCES chapters(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_chapter (user_id, chapter_id),
    INDEX idx_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

## Correctness Properties

### 1. 数据一致性约束

- **用户 ID 外键约束**：所有用户相关表的外键设置 `ON DELETE CASCADE`，确保用户删除时数据同步清理
- **题目唯一性**：每题有唯一 ID，避免重复题目
- **答题记录原子性**：每次答题操作使用事务，确保记录完整

### 2. 业务约束

- **密码安全**：使用 `password_hash()` 存储，采用 bcrypt 算法
- **Session 安全**：使用加密的 remember_token，有效期 7 天
- **防刷机制**：同一题目 5 分钟内不重复记录答题数据
- **考试公平性**：模拟考试题目随机抽取，记录 JSON 格式答案防止篡改

### 3. 性能约束

- **数据库索引**：所有查询字段建立适当索引
- **分页查询**：大数据量表使用 LIMIT/OFFSET 分页
- **缓存策略**：题库数据使用 Redis 缓存（可选）

## Error Handling

### 1. 前端错误处理

```javascript
// 全局错误监听
window.addEventListener('error', (e) => {
    console.error('Frontend error:', e.message);
    // 上报错误日志
    fetch('/api/log-error', {
        method: 'POST',
        body: JSON.stringify({
            message: e.message,
            url: e.filename,
            line: e.lineno,
            column: e.colno
        })
    });
});

// AJAX 请求错误处理
async function safeFetch(url, options = {}) {
    try {
        const response = await fetch(url, options);
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }
        return await response.json();
    } catch (error) {
        console.error('Request failed:', error);
        showToast('操作失败，请重试', 'error');
        return null;
    }
}
```

### 2. 后端异常处理

```php
// app/Helpers/ErrorHandler.php
class ErrorHandler {
    public static function handle(Exception $e) {
        // 记录错误日志
        error_log($e->getMessage() . " in " . $e->getFile() . ":" . $e->getLine());
        
        // 开发环境显示详细错误
        if (getenv('APP_ENV') === 'development') {
            echo "<h1>Error:</h1>" . $e->getMessage();
            echo "<pre>" . $e->getTraceAsString() . "</pre>";
        } else {
            // 生产环境显示友好提示
            http_response_code(500);
            include __DIR__ . '/../templates/pages/error/500.php';
        }
    }
}

// 数据库错误处理
class Database {
    public function query($sql, $params = []) {
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            error_log("DB Error: " . $e->getMessage());
            throw new Exception("数据库操作失败");
        }
    }
}
```

### 3. 常见错误场景处理

| 场景 | 错误类型 | 处理策略 |
|------|---------|----------|
| 数据库连接失败 | PDOException | 重试 3 次，失败后显示维护页面 |
| 用户未登录 | AuthException | 重定向到登录页，保存当前 URL |
| 题目不存在 | NotFoundException | 显示 404 页面，推荐返回首页 |
| 网络超时 | TimeoutException | 提示用户重试，保存答题进度到本地 |
| 权限不足 | ForbiddenException | 显示 403 页面，引导申请权限 |

## Test Strategy

### 1. 单元测试（PHPUnit）

```php
// tests/Unit/QuestionTest.php
class QuestionTest extends TestCase {
    public function testGetRandomQuestions() {
        $questionModel = new Question();
        $questions = $questionModel->getRandom(10);
        
        $this->assertCount(10, $questions);
        $this->assertNotNull($questions[0]->question_text);
        $this->assertNotNull($questions[0]->correct_answer);
    }
    
    public function testGetChapterQuestions() {
        $questionModel = new Question();
        $questions = $questionModel->getByChapterId(1);
        
        foreach ($questions as $q) {
            $this->assertEquals(1, $q->chapter_id);
        }
    }
}
```

### 2. 集成测试

```php
// tests/Integration/ExamTest.php
class ExamTest extends TestCase {
    public function testSubmitExamAndGetScore() {
        // 创建测试用户
        $user = $this->createTestUser();
        
        // 开始考试
        $response = $this->post('/exam/start', ['user_id' => $user->id]);
        $this->assertEquals(200, $response->getStatusCode());
        
        // 提交答案
        $answers = $this->generateRandomAnswers(100);
        $response = $this->post('/exam/submit', [
            'user_id' => $user->id,
            'answers' => $answers
        ]);
        
        $result = json_decode($response->getBody());
        $this->assertGreaterThanOrEqual(0, $result->score);
        $this->assertLessThanOrEqual(100, $result->score);
        $this->assertNotNull($result->exam_id);
    }
}
```

### 3. 端到端测试（Selenium）

```php
// tests/E2E/PracticeFlowTest.php
class PracticeFlowTest extends TestCase {
    public function testUserCanCompleteChapterPractice() {
        $I = new AcceptanceTester($scenario);
        $I->amOnPage('/login');
        $I->fillField('phone', '13800138000');
        $I->fillField('password', 'test123456');
        $I->click('登录');
        
        $I->see('练习');
        $I->click('/practice/chapter/1');
        $I->seeElement('.question-card');
        
        // 作答第一题
        $I->click('.option:first-child');
        $I->click('下一题');
        $I->see('解析');
        
        // 验证进度更新
        $I->see('第 2/100 题');
    }
}
```

### 4. 性能测试

```yaml
# k6 性能测试脚本
import http from 'k6/http';
import { check, sleep } from 'k6';

export let options = {
  vus: 100,
  duration: '30s',
};

export default function() {
  // 模拟用户加载题目
  let res = http.get('http://localhost/practice/question/1');
  check(res, {
    'status was 200': (r) => r.status == 200,
    'load time < 300ms': (r) => r.timings.duration < 300,
  });
  sleep(1);
}
```

### 5. 测试覆盖率要求

- **控制器层**：80%+
- **模型层**：90%+
- **前端核心 JS**：70%+
- **关键业务流程**：100%

## References

[^1]: (PHP 官方文档) - [PHP 8.0 新特性](https://www.php.net/manual/zh/migration80.incompatible.php)
[^2]: (MySQL 官方文档) - [InnoDB 最佳实践](https://dev.mysql.com/doc/refman/8.0/en/innodb-best-practices.html)
[^3]: (Tailwind CSS) - [响应式设计指南](https://tailwindcss.com/docs/responsive-design)
[^4]: (OWASP) - [Web 应用安全测试指南](https://owasp.org/www-project-web-security-testing-guide/)
