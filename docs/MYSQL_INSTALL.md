# MySQL 5.6+ 安装和配置指南

## 系统要求

- **MySQL**: 5.6.0 或更高版本
- **MariaDB**: 10.0 或更高版本（完全兼容）
- **PHP**: 5.6.0 或更高版本（推荐 7.4+）
- **数据库字符集**: utf8mb4

## MySQL 5.6 特殊配置

### 1. 启用 utf8mb4 支持

MySQL 5.5.3+ 开始支持 utf8mb4，但需要手动配置。

**编辑 MySQL 配置文件** (`/etc/my.cnf` 或 `/etc/mysql/my.cnf`):

```ini
[client]
default-character-set = utf8mb4

[mysql]
default-character-set = utf8mb4

[mysqld]
character-set-server = utf8mb4
collation-server = utf8mb4_unicode_ci
init-connect = 'SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci'
```

**重启 MySQL**:
```bash
sudo systemctl restart mysql
```

**验证配置**:
```sql
SHOW VARIABLES LIKE 'character_set%';
SHOW VARIABLES LIKE 'collation%';
```

应该看到：
```
character_set_client      | utf8mb4
character_set_connection  | utf8mb4
character_set_database    | utf8mb4
character_set_results     | utf8mb4
character_set_server      | utf8mb4
collation_connection      | utf8mb4_unicode_ci
collation_database        | utf8mb4_unicode_ci
collation_server          | utf8mb4_unicode_ci
```

### 2. 配置 SQL 模式

MySQL 5.6 默认严格模式可能导致兼容性问题，建议配置为:

```sql
SET SESSION sql_mode = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';
```

**永久配置**（添加到 `my.cnf`）:
```ini
[mysqld]
sql_mode = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION'
```

### 3. 调整 InnoDB 配置（可选）

对于大型题库，优化 InnoDB 性能:

```ini
[mysqld]
innodb_buffer_pool_size = 1G
innodb_log_file_size = 256M
innodb_flush_log_at_trx_commit = 2
innodb_flush_method = O_DIRECT
```

## 安装步骤

### 1. 创建数据库

```sql
CREATE DATABASE IF NOT EXISTS driver_exam 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;
```

### 2. 创建数据库用户

```sql
CREATE USER 'driver_exam_user'@'localhost' IDENTIFIED BY 'your_secure_password';
GRANT ALL PRIVILEGES ON driver_exam.* TO 'driver_exam_user'@'localhost';
FLUSH PRIVILEGES;
```

### 3. 导入数据库结构

```bash
mysql -u driver_exam_user -p driver_exam < database/schema.sql
```

### 4. 验证表已创建

```sql
USE driver_exam;
SHOW TABLES;
```

应该看到所有表:
```
chapters
questions
users
institutions
user_records
wrong_questions
favorites
learning_progress
exam_records
verification_codes
system_settings
operation_logs
```

## 常见问题

### 问题 1: 字符集不是 utf8mb4

**症状**: 插入中文乱码或 emoji 报错

**解决方案**:
```sql
ALTER DATABASE driver_exam CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- 对每个表执行
ALTER TABLE table_name CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 问题 2: 表空间不足

**症状**: `Error: 1114 - The table is full`

**解决方案**:
```sql
-- 检查表空间
SHOW TABLE STATUS LIKE 'questions';

-- 优化表
OPTIMIZE TABLE questions;

-- 如果是文件限制，修改 my.cnf
[mysqld]
innodb_file_per_table = 1
```

### 问题 3: 连接数过多

**症状**: `Error: 1040 - Too many connections`

**解决方案**:
```sql
-- 查看当前最大连接数
SHOW VARIABLES LIKE 'max_connections';

-- 增加连接数（临时）
SET GLOBAL max_connections = 500;

-- 永久修改，添加到 my.cnf
[mysqld]
max_connections = 500
```

### 问题 4: 外键约束失败

**症状**: `Error: 1217 - Cannot delete or update a parent row`

**解决方案**:
```sql
-- 临时禁用外键检查
SET FOREIGN_KEY_CHECKS = 0;

-- 执行操作
DELETE FROM users WHERE id = 1;

-- 重新启用外键检查
SET FOREIGN_KEY_CHECKS = 1;
```

## MariaDB 兼容性

如果使用 MariaDB 10.0+:

```bash
# 安装 MariaDB
sudo apt-get install mariadb-server

# MariaDB 配置与 MySQL 5.6 基本相同
# 字符集和外键设置完全兼容
```

## 性能优化建议

### 1. 创建索引（已包含在 schema.sql 中）

```sql
-- 确保所有表都有适当的索引
SHOW INDEX FROM questions;
SHOW INDEX FROM user_records;
SHOW INDEX FROM exam_records;
```

### 2. 定期清理

```sql
-- 清理过期的验证码
DELETE FROM verification_codes WHERE expires_at < NOW();

-- 清理旧日志（可选）
DELETE FROM operation_logs WHERE created_at < DATE_SUB(NOW(), INTERVAL 90 DAY);
```

### 3. 分析表性能

```sql
-- 检查慢查询日志
SHOW VARIABLES LIKE 'slow_query_log';

-- 分析表
ANALYZE TABLE questions;
ANALYZE TABLE user_records;
ANALYZE TABLE exam_records;
```

## 备份和恢复

### 备份

```bash
# 完整备份
mysqldump -u driver_exam_user -p driver_exam > driver_exam_backup.sql

# 只备份结构
mysqldump -u driver_exam_user -p --no-data driver_exam > driver_exam_structure.sql

# 只备份数据
mysqldump -u driver_exam_user -p --no-create-info driver_exam > driver_exam_data.sql
```

### 恢复

```bash
mysql -u driver_exam_user -p driver_exam < driver_exam_backup.sql
```

## 升级 MySQL 5.6 到 5.7+

建议升级到 MySQL 5.7 或 8.0 以获得更好的性能和功能:

```bash
# Ubuntu/Debian
sudo apt-get upgrade mysql-server

# CentOS/RHEL
sudo yum upgrade mysql-server
```

**注意**: 升级前先备份数据！

## 检查清单

- [ ] MySQL 版本 >= 5.6.0
- [ ] 字符集 utf8mb4 已配置
- [ ] 排序规则 utf8mb4_unicode_ci 已设置
- [ ] SQL 模式已适当配置
- [ ] InnoDB 引擎已启用
- [ ] 数据库和表已创建
- [ ] 数据库用户权限已配置
- [ ] 备份策略已制定