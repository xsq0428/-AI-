#!/bin/bash
# 手动登录测试

echo "测试步骤:"
echo "1. 访问 http://localhost:1024/login"
echo "2. 应该能看到 CSRF token"
echo "3. 测试表单提交..."
echo ""

# 获取登录页面
LOGIN_PAGE=$(curl -s http://localhost:1024/login)

# 提取 CSRF token
CSRF_TOKEN=$(echo "$LOGIN_PAGE" | grep -oP 'name="_token" value="\K[^"]+')

if [ -n "$CSRF_TOKEN" ]; then
    echo "✅ CSRF Token 获取成功：$CSRF_TOKEN"
    
    # 使用 Python 测试登录（因为有 curl 扩展问题）
    python3 << PYTHON
import http.client
import urllib.parse

# 创建连接
conn = http.client.HTTPConnection("localhost", 1024)

# 登录数据
params = urllib.parse.urlencode({
    'account': 'admin@exam.com',
    'password': 'admin123',
    '_token': '$CSRF_TOKEN'
})

headers = {
    'Content-Type': 'application/x-www-form-urlencoded',
    'Cookie': 'PHPSESSID=test123'
}

# 发送 POST 请求
conn.request("POST", "/login", params, headers)
response = conn.getresponse()

print(f"\nHTTP 状态码：{response.status}")
print(f"响应头部长度：{len(response.getheaders())}")

body = response.read().decode('utf-8')
print(f"响应体长度：{len(body)} 字符")

if '管理员' in body or 'dashboard' in body.lower():
    print("\n✅ 登录成功")
elif '密码错误' in body or '账号不存在' in body:
    print("\n❌ 登录失败：账号或密码错误")
elif '_token' in body:
    print("\n⚠️  可能 CSRF 验证失败，返回了登录表单")
else:
    print("\n❓ 状态未知")

conn.close()
PYTHON
else
    echo "❌ CSRF Token 获取失败"
fi
