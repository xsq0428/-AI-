#!/bin/bash

# 科目一在线考试系统 - 功能测试脚本
# 用于测试系统的各项功能

set -e

echo "============================================"
echo "  科目一在线考试系统 - 功能测试"
echo "============================================"
echo ""

# 颜色定义
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# 测试统计
TOTAL_TESTS=0
PASSED_TESTS=0
FAILED_TESTS=0

# 测试函数
test_database() {
    echo -e "${YELLOW}测试 1: 数据库连接${NC}"
    TOTAL_TESTS=$((TOTAL_TESTS + 1))
    
    mysql -u"$DB_USERNAME" -p"$DB_PASSWORD" -e "USE driver_exam; SELECT '数据库连接成功' AS status;" 2>/dev/null
    
    if [ $? -eq 0 ]; then
        echo -e "${GREEN}✓ 数据库连接测试通过${NC}"
        PASSED_TESTS=$((PASSED_TESTS + 1))
    else
        echo -e "${RED}✗ 数据库连接测试失败${NC}"
        FAILED_TESTS=$((FAILED_TESTS + 1))
    fi
    echo ""
}

test_tables() {
    echo -e "${YELLOW}测试 2: 数据表完整性${NC}"
    TOTAL_TESTS=$((TOTAL_TESTS + 1))
    
    EXPECTED_TABLES="chapters questions users user_records wrong_questions favorites learning_progress exam_records verification_codes system_settings operation_logs"
    
    for table in $EXPECTED_TABLES; do
        result=$(mysql -u"$DB_USERNAME" -p"$DB_PASSWORD" -e "USE driver_exam; SHOW TABLES LIKE '$table';" 2>/dev/null | grep -c "$table" || echo "0")
        if [ "$result" -eq 0 ]; then
            echo -e "${RED}  表 $table 不存在${NC}"
            FAILED=1
        fi
    done
    
    if [ -z "$FAILED" ]; then
        echo -e "${GREEN}✓ 数据表完整性测试通过${NC}"
        PASSED_TESTS=$((PASSED_TESTS + 1))
    else
        echo -e "${RED}✗ 数据表完整性测试失败${NC}"
        FAILED_TESTS=$((FAILED_TESTS + 1))
    fi
    echo ""
}

test_questions() {
    echo -e "${YELLOW}测试 3: 题库数据${NC}"
    TOTAL_TESTS=$((TOTAL_TESTS + 1))
    
    count=$(mysql -u"$DB_USERNAME" -p"$DB_PASSWORD" -e "USE driver_exam; SELECT COUNT(*) FROM questions;" 2>/dev/null | tail -1)
    
    if [ "$count" -gt 0 ]; then
        echo -e "${GREEN}✓ 题库数据测试通过（共$count 道题）${NC}"
        PASSED_TESTS=$((PASSED_TESTS + 1))
    else
        echo -e "${RED}✗ 题库数据测试失败（题库为空）${NC}"
        FAILED_TESTS=$((FAILED_TESTS + 1))
    fi
    echo ""
}

test_php_syntax() {
    echo -e "${YELLOW}测试 4: PHP 语法检查${NC}"
    TOTAL_TESTS=$((TOTAL_TESTS + 1))
    
    FAILED=0
    for file in $(find app/ -name "*.php"); do
        php -l "$file" > /dev/null 2>&1
        if [ $? -ne 0 ]; then
            echo -e "${RED}  $file 语法错误${NC}"
            FAILED=1
        fi
    done
    
    if [ -z "$FAILED" ]; then
        echo -e "${GREEN}✓ PHP 语法检查通过${NC}"
        PASSED_TESTS=$((PASSED_TESTS + 1))
    else
        echo -e "${RED}✗ PHP 语法检查失败${NC}"
        FAILED_TESTS=$((FAILED_TESTS + 1))
    fi
    echo ""
}

test_permissions() {
    echo -e "${YELLOW}测试 5: 目录权限检查${NC}"
    TOTAL_TESTS=$((TOTAL_TESTS + 1))
    
    FAILED=0
    for dir in storage/logs storage/cache storage/sessions public/uploads; do
        if [ ! -d "$dir" ]; then
            mkdir -p "$dir"
            chmod 775 "$dir"
        fi
        
        if [ ! -w "$dir" ]; then
            echo -e "${RED}  $dir 不可写${NC}"
            FAILED=1
        fi
    done
    
    if [ -z "$FAILED" ]; then
        echo -e "${GREEN}✓ 目录权限检查通过${NC}"
        PASSED_TESTS=$((PASSED_TESTS + 1))
    else
        echo -e "${RED}✗ 目录权限检查失败${NC}"
        FAILED_TESTS=$((FAILED_TESTS + 1))
    fi
    echo ""
}

test_config() {
    echo -e "${YELLOW}测试 6: 配置文件检查${NC}"
    TOTAL_TESTS=$((TOTAL_TESTS + 1))
    
    FAILED=0
    REQUIRED_FILES=".env composer.json config/app.php config/database.php"
    
    for file in $REQUIRED_FILES; do
        if [ ! -f "$file" ]; then
            echo -e "${RED}  $file 不存在${NC}"
            FAILED=1
        fi
    done
    
    if [ -z "$FAILED" ]; then
        echo -e "${GREEN}✓ 配置文件检查通过${NC}"
        PASSED_TESTS=$((PASSED_TESTS + 1))
    else
        echo -e "${RED}✗ 配置文件检查失败${NC}"
        FAILED_TESTS=$((FAILED_TESTS + 1))
    fi
    echo ""
}

# 执行测试
echo "环境准备..."
source .env 2>/dev/null || export DB_USERNAME="root"

test_database
test_tables
test_questions
test_php_syntax
test_permissions
test_config

# 输出测试结果
echo "============================================"
echo "  测试结果汇总"
echo "============================================"
echo -e "总测试数：${YELLOW}$TOTAL_TESTS${NC}"
echo -e "通过：${GREEN}$PASSED_TESTS${NC}"
echo -e "失败：${RED}$FAILED_TESTS${NC}"
echo ""

if [ $FAILED_TESTS -eq 0 ]; then
    echo -e "${GREEN}所有测试通过！✓${NC}"
    exit 0
else
    echo -e "${RED}有$FAILED_TESTS 项测试失败，请检查！${NC}"
    exit 1
fi
