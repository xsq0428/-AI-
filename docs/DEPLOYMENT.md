# 科目一在线考试系统 - 安装部署文档

**版本**: 1.0  
**更新日期**: 2026-05-28

---

## 快速开始

### 方式一：Docker 部署（推荐）

```bash
# 1. 克隆项目
git clone <repository-url>
cd driver-exam-system

# 2. 配置环境变量
cp .env.example .env
# 编辑 .env 文件，修改数据库密码

# 3. 启动 Docker 容器
docker-compose up -d

# 4. 查看日志
docker-compose logs -f

# 5. 访问系统
# http://localhost:8080

# 6. 测试账号
# 管理员：admin@exam.com / admin123
```

### 方式二：手动部署

#### 环境要求

- **PHP**: >= 5.6 (PHP 8.0+ 推荐)
- **MySQL**: >= 5.6 或 MariaDB >= 10.0
- **Composer**: 最新版本
- **Web 服务器**: Apache/Nginx

#### 安装步骤

**1. 安装 PHP 扩展**

```bash
# Ubuntu/Debian
apt-get install php php-mysql php-mbstring php-xml php-gd php-zip

# CentOS/RHEL
yum install php php-mysqlnd php-mbstring php-xml php-gd php-zip
```

**2. 安装 Composer**

```bash
curl -sS https://getcomposer.org/installer | php
mv composer.phar /usr/local/bin/composer
```

**3. 部署项目文件**

```bash
cd /var/www/html
# 上传项目文件或 git clone
composer install --no-dev --optimize-autoloader
```

**4. 配置数据库**

```sql
-- 创建数据库
CREATE DATABASE driver_exam CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- 创建用户
CREATE USER 'driver_exam'@'localhost' IDENTIFIED BY 'your_password';
GRANT ALL PRIVILEGES ON driver_exam.* TO 'driver_exam'@'localhost';
FLUSH PRIVILEGES;
```

**5. 导入数据库**

```bash
mysql -u driver_exam -p driver_exam < database/schema.sql
mysql -u driver_exam -p driver_exam < database/seed_data.sql
```

**6. 配置环境变量**

```bash
cp .env.example .env
vi .env  # 编辑数据库连接信息
```

**7. 设置目录权限**

```bash
chown -R www-data:www-data /var/www/html
chmod -R 775 storage/
chmod -R 775 public/uploads/
```

**8. 配置 Apache**

```bash
# 启用重写模块
a2enmod rewrite

# 创建站点配置
cat > /etc/apache2/sites-available/driver-exam.conf <<EOF
<VirtualHost *:80>
    ServerName your-domain.com
    DocumentRoot /var/www/html/public
    
    <Directory /var/www/html/public>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog \${APACHE_LOG_DIR}/error.log
    CustomLog \${APACHE_LOG_DIR}/access.log combined
</VirtualHost>
EOF

# 启用站点
a2ensite driver-exam
systemctl restart apache2
```

**9. 配置 Nginx（可选）**

```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /var/www/html/public;
    
    index index.php index.html;
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.0-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }
    
    location ~ /\.ht {
        deny all;
    }
    
    location ~ /\.(env|git|htaccess) {
        deny all;
    }
}
```

---

## 生产环境配置

### 安全配置

**1. 修改 .env 文件**

```bash
APP_ENV=production
APP_DEBUG=false
APP_KEY=YourRandomSecretKey32Characters

DB_PASSWORD=StrongPassword

SESSION_DRIVER=file
SESSION_SECURE=true
```

**2. 生成 APP_KEY**

```bash
php -r "echo bin2hex(random_bytes(16));"
# 将输出结果填入 .env 文件的 APP_KEY
```

**3. 配置 HTTPS**

```bash
# 使用 Let's Encrypt 证书
apt-get install certbot python3-certbot-apache
certbot --apache -d your-domain.com
```

**4. 配置防火墙**

```bash
# Ubuntu UFW
ufw allow 80/tcp
ufw allow 443/tcp
ufw allow 22/tcp
ufw enable

# CentOS firewalld
firewall-cmd --permanent --add-service=http
firewall-cmd --permanent --add-service=https
firewall-cmd --permanent --add-service=ssh
firewall-cmd --reload
```

### 性能优化

**1. 启用 OPCache**

```ini
# /etc/php/8.0/apache2/conf.d/10-opcache.ini
opcache.enable=1
opcache.memory_consumption=128
opcache.interned_strings_buffer=8
opcache.max_accelerated_files=4000
opcache.revalidate_freq=60
```

**2. 配置 MySQL 优化**

```ini
# /etc/mysql/mysql.conf.d/mysqld.cnf
[mysqld]
innodb_buffer_pool_size=1G
max_connections=200
query_cache_size=32M
query_cache_type=1
```

**3. 启用 Gzip 压缩**

```apache
# Apache .htaccess 已配置，确认模块已启用
a2enmod deflate
```

**4. 配置浏览器缓存**

已在 `.htaccess` 中配置，确保 `mod_expires` 已启用：
```bash
a2enmod expires
```

---

## 运维管理

### 日志管理

**日志位置**:
```
storage/logs/app.log      # 应用日志
/var/log/apache2/         # Apache 日志
/var/log/mysql/           # MySQL 日志
```

**日志轮转**（logrotate）:

```bash
cat > /etc/logrotate.d/driver-exam <<EOF
/var/www/html/storage/logs/*.log {
    daily
    rotate 30
    compress
    delaycompress
    missingok
    notifempty
    create 0644 www-data www-data
    postrotate
        systemctl reload apache2 > /dev/null 2>&1 || true
    endscript
}
EOF
```

### 备份策略

**1. 数据库备份**

```bash
cat > /usr/local/bin/backup-driver-exam.sh <<'EOF'
#!/bin/bash
BACKUP_DIR="/backups/driver-exam"
DATE=$(date +%Y%m%d_%H%M%S)

mkdir -p $BACKUP_DIR

# 备份数据库
mysqldump -u driver_exam -p'your_password' \
    --single-transaction \
    driver_exam > $BACKUP_DIR/db_$DATE.sql

# 压缩备份
gzip $BACKUP_DIR/db_$DATE.sql

# 删除 30 天前的备份
find $BACKUP_DIR -name "db_*.sql.gz" -mtime +30 -delete

echo "Backup completed: db_$DATE.sql.gz"
EOF

chmod +x /usr/local/bin/backup-driver-exam.sh

# 添加到 crontab
crontab -e
# 每天凌晨 2 点备份
0 2 * * * /usr/local/bin/backup-driver-exam.sh
```

**2. 文件备份**

```bash
# 备份 uploads 目录
tar -czf /backups/driver-exam/uploads_$(date +%Y%m%d).tar.gz public/uploads/
```

### 监控告警

**1. 系统监控**

```bash
# 安装 htop 和 iotop
apt-get install htop iotop

# 监控系统资源
htop

# 监控磁盘 IO
iotop
```

**2. 数据库监控**

```sql
-- 查看连接数
SHOW STATUS LIKE 'Threads_connected';

-- 查看慢查询
SHOW VARIABLES LIKE 'slow_query_log';
SHOW GLOBAL STATUS LIKE 'Slow_queries';

-- 查看当前查询
SHOW PROCESSLIST;
```

**3. 应用监控**

```bash
# 检查服务状态
systemctl status apache2
systemctl status mysql

# 检查端口监听
netstat -tlnp | grep :80

# 检查磁盘空间
df -h
```

---

## 故障排查

### 常见问题

**1. 数据库连接失败**

```bash
# 检查 MySQL 是否运行
systemctl status mysql

# 检查数据库用户权限
mysql -u root -p
GRANT ALL PRIVILEGES ON driver_exam.* TO 'driver_exam'@'localhost';
FLUSH PRIVILEGES;
```

**2. 500 错误**

```bash
# 查看错误日志
tail -f /var/log/apache2/error.log
tail -f storage/logs/app.log

# 检查 PHP 错误
php -l public/index.php

# 检查文件权限
ls -la storage/
```

**3. 页面空白**

```bash
# 开启调试模式
vi .env
APP_DEBUG=true

# 检查 PHP 错误
tail -f /var/log/apache2/error.log
```

**4. 验证码/Session 问题**

```bash
# 检查 Session 目录权限
ls -la storage/sessions/
chmod -R 775 storage/sessions
chown www-data:www-data storage/sessions
```

**5. 文件上传失败**

```bash
# 检查 uploads 目录权限
ls -la public/uploads/
chmod -R 775 public/uploads

# 检查 PHP 配置
php -i | grep upload_max_filesize
vi /etc/php/8.0/apache2/php.ini
upload_max_filesize = 10M
post_max_size = 10M
systemctl restart apache2
```

---

## 升级维护

### 系统升级

```bash
# 1. 备份现有数据
/usr/local/bin/backup-driver-exam.sh

# 2. 进入维护模式
cat > /var/www/html/public/maintenance.html <<EOF
<!DOCTYPE html>
<html><head><title>系统维护</title></head>
<body><h1>系统维护中，请稍后再试</h1></body>
</html>
EOF

# 3. 更新代码
git pull origin main
composer install --no-dev --optimize-autoloader

# 4. 更新数据库（如有）
# mysql -u driver_exam -p driver_exam < database/upgrade.sql

# 5. 清除缓存
rm -rf storage/cache/*

# 6. 重启服务
systemctl restart apache2

# 7. 关闭维护模式
rm public/maintenance.html
```

---

## 技术支持

- **官方文档**: https://github.com/monkeycode-ai/driver-exam-system
- **Issue 反馈**: https://github.com/monkeycode-ai/driver-exam-system/issues
- **应急联系**: admin@example.com

---

## 附录

### 系统健康检查清单

- [ ] 数据库连接正常
- [ ] 所有数据表存在
- [ ] 题库数据完整
- [ ] PHP 语法检查通过
- [ ] 目录权限正确
- [ ] 配置文件完整
- [ ] HTTPS 配置正确
- [ ] 备份策略已配置
- [ ] 日志轮转已配置
- [ ] 监控告警已配置
- [ ] 防火墙已配置
- [ ] 性能优化已启用

### 常用命令速查

```bash
# 启动服务
docker-compose up -d

# 查看日志
docker-compose logs -f

# 重启服务
docker-compose restart

# 进入容器
docker-compose exec web bash

# 数据库备份
docker-compose exec db mysqldump -u root -p driver_exam > backup.sql

# 停止服务
docker-compose down

# 运行测试
./tests/run_tests.sh
```

---

**文档版本**: 1.0  
**最后更新**: 2026-05-28  
**维护人员**: 运维团队
