# 科目一在线考试系统

基于 PHP + MySQL 的科目一（驾照理论考试）在线学习平台。

## 功能特性

- ✅ **在线练习** - 顺序练习、章节练习
- ✅ **模拟考试** - 全真模拟，100 题/45 分钟/90 分及格
- ✅ **错题集** - 智能收集错题，针对性强化
- ✅ **收藏夹** - 重点难点题目收藏
- ✅ **学习进度** - 完整的学习数据统计和可视化
- ✅ **用户系统** - 注册登录、密码找回、记住我
- ✅ **机构管理** - 驾校后台、学员管理、数据导出
- ✅ **响应式设计** - 适配手机、平板、电脑

## 技术栈

- **后端**: PHP 8.0+ (兼容 PHP 5.6+)
- **数据库**: MySQL 5.6+ / MariaDB 10.0+
- **前端**: HTML5 + Tailwind CSS + 原生 JavaScript
- **图标**: Lucide Icons
- **字体**: Google Fonts (Poppins + Open Sans)

## 快速开始

### 环境要求

- PHP >= 5.6 (推荐 8.0+)
- MySQL >= 5.6 或 MariaDB >= 10.0
- Composer
- Web 服务器（Apache/Nginx，开发环境可用 PHP 内置服务器）

### 安装步骤

1. **克隆项目**
```bash
git clone <repository-url>
cd driver-exam-system
```

2. **安装依赖**
```bash
composer install
```

3. **配置环境变量**
```bash
cp .env.example .env
```

编辑 `.env` 文件，配置数据库连接：
```env
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=driver_exam
DB_USERNAME=root
DB_PASSWORD=your_password
```

4. **导入数据库**
```bash
mysql -u root -p < database/schema.sql
```

5. **启动开发服务器**
```bash
# 方式 1: 使用 Composer 脚本
composer dev

# 方式 2: 直接使用 PHP
cd public
php -S localhost:8000
```

访问 http://localhost:8000

### 默认管理员账号

- 邮箱：`admin@exam.com`
- 密码：`admin123`

**注意**: 首次登录后请立即修改密码！

## 项目结构

```
driver-exam-system/
├── app/
│   ├── Controllers/    # 控制器
│   ├── Models/         # 数据模型
│   ├── Middleware/     # 中间件
│   └── Helpers/        # 辅助函数
├── config/             # 配置文件
├── database/
│   ├── schema.sql      # 数据库结构
│   └── seeds/          # 初始数据
├── public/
│   ├── assets/         # 静态资源
│   ├── uploads/        # 上传文件
│   └── index.php       # 入口文件
├── templates/          # 视图模板
├── routes/
│   └── web.php         # 路由定义
├── storage/
│   ├── logs/           # 日志文件
│   ├── cache/          # 缓存文件
│   └── sessions/       # Session 文件
└── tests/              # 测试文件
```

## 开发命令

```bash
# 运行测试
composer test

# 代码检查
composer lint

# 静态分析
composer stan

# 自动修复代码风格
composer fix

# 导入题库数据
composer db:seed
```

## 部署文档

详见 [部署文档](docs/DEPLOYMENT.md)

## 浏览器支持

- Chrome (推荐)
- Firefox
- Safari
- Edge
- 移动浏览器

## 安全提示

- 生产环境请设置 `APP_DEBUG=false`
- 修改 `.env` 中的 `APP_KEY`
- 使用强密码并定期更换
- 启用 HTTPS
- 配置防火墙和访问控制

## 许可证

MIT License

## 贡献

欢迎提交 Issue 和 Pull Request！

## 联系方式

- 项目地址：https://github.com/monkeycode-ai/driver-exam-system
- 问题反馈：https://github.com/monkeycode-ai/driver-exam-system/issues
