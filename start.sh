#!/bin/bash

# 科目一在线考试系统 - 快速启动脚本
# 适用于开发环境

set -e

echo "===== 科目一在线考试系统 - 快速启动 ====="

# 检查 PHP 版本
echo "检查 PHP 版本..."
php_version=$(php -v | head -n 1 | cut -d ' ' -f 2)
echo "PHP 版本：$php_version"

# 检查是否安装 Composer 依赖
if [ ! -d "vendor" ]; then
    echo "安装 Composer 依赖..."
    composer install --no-interaction --prefer-dist --optimize-autoloader
fi

# 检查 .env 文件
if [ ! -f ".env" ]; then
    echo "创建 .env 配置文件..."
    cp .env.example .env
    echo "请编辑 .env 文件配置数据库连接信息"
    read -p "按回车键继续或 Ctrl+C 退出..."
fi

# 检查数据库连接
echo "检查数据库连接..."
db_host=${DB_HOST:-localhost}
db_name=${DB_DATABASE:-driver_exam}
db_user=${DB_USERNAME:-root}

# 创建数据库（如果不存在）
echo "创建数据库..."
mysql -u"$db_user" -p -e "CREATE DATABASE IF NOT EXISTS \`$db_name\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" 2>/dev/null || {
    echo "数据库连接失败，请检查配置"
    exit 1
}

# 导入数据库结构
echo "导入数据库结构..."
mysql -u"$db_user" -p"$db_pass" "$db_name" < database/schema.sql

# 创建必要的目录
echo "创建存储目录..."
mkdir -p storage/{logs,cache,sessions}
chmod -R 775 storage/
mkdir -p public/uploads
chmod -R 775 public/uploads

# 启动开发服务器
echo ""
echo "启动开发服务器..."
echo "访问地址：http://localhost:8000"
echo "管理员账号：admin@exam.com / admin123"
echo ""
echo "按 Ctrl+C 停止服务器"
echo ""

cd public
php -S localhost:8000
