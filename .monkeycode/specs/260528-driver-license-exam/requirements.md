# 科目一在线考试系统 - 需求文档

## Introduction

本项目是一个面向驾校学员和培训机构的科目一（机动车驾驶员理论考试）在线学习平台。系统提供完整的题库练习、模拟考试、错题收集和学习进度追踪功能，支持多端响应式设计，帮助用户高效备考科目一考试。

## Glossary

- **学员用户**：通过平台进行科目一学习练习的驾照考生
- **机构管理员**：驾校或培训机构的管理者，可管理学员和学习数据
- **题库**：包含科目一全部考试知识点的题目集合（1500+ 道题）
- **顺序练习**：按章节顺序逐题作答的学习模式
- **模拟考试**：随机抽取 100 道题，限时 45 分钟，90 分及格的仿真考试模式
- **错题集**：自动收集用户答错的题目，支持反复练习
- **收藏夹**：用户手动收藏的重点/难点题目
- **章节分类**：按知识点划分的题目类别（如交通信号、安全法规等）
- **答题解析**：每道题目提供的正确答案详解和知识点说明

## Requirements

### REQ-001 用户注册与认证

**User Story:** AS 潜在学员用户，I WANT 通过手机号或邮箱注册账号，SO THAT 可以保存学习进度并使用完整功能

#### Acceptance Criteria

1. WHEN 用户访问注册页面，系统 SHALL 提供手机号注册和邮箱注册两种选项
2. WHEN 用户提交注册信息，系统 SHALL 验证手机号/邮箱格式的有效性
3. WHEN 用户设置密码，系统 SHALL 要求密码长度不少于 6 位且包含字母和数字
4. WHEN 注册成功，系统 SHALL 自动登录并跳转至学习首页
5. IF 手机号/邮箱已被注册，系统 SHALL 提示"该账号已被注册"
6. WHILE 用户已登录，系统 SHALL 在页面右上角显示用户头像和昵称

---

### REQ-002 用户登录

**User Story:** AS 已注册用户，I WANT 使用账号密码登录系统，SO THAT 可以继续我的学习进度

#### Acceptance Criteria

1. WHEN 用户输入正确的手机号/邮箱和密码，系统 SHALL 登录成功并跳转至首页
2. WHEN 用户输入错误的密码，系统 SHALL 提示"密码错误，剩余尝试次数 N 次"
3. IF 密码连续错误 5 次，系统 SHALL 锁定账号 30 分钟并发送解锁邮件
4. WHILE 用户选择"记住我"，系统 SHALL 保持 7 天内免登录
5. WHEN 用户忘记密码，系统 SHALL 提供通过手机验证码重置密码功能

---

### REQ-003 机构管理员后台

**User Story:** AS 机构管理员，I WANT 管理学员账号和学习数据，SO THAT 可以跟踪学员的学习情况

#### Acceptance Criteria

1. WHEN 管理员登录，系统 SHALL 显示驾校管理后台入口
2. WHILE 管理员在后台，系统 SHALL 提供学员列表、学习进度统计功能
3. WHEN 管理员查看学员详情，系统 SHALL 显示该学员的答题正确率、学习时长、模拟考试成绩
4. WHEN 管理员批量导入学员，系统 SHALL 支持 Excel 文件上传并自动创建账号
5. 机构管理员 SHALL 能够导出学员学习报告（PDF/Excel 格式）

---

### REQ-004 题库管理

**User Story:** AS 系统，I WANT 存储和管理 1500+ 道科目一题目，SO THAT 用户可以完整练习

#### Acceptance Criteria

1. 题库 SHALL 包含不少于 1500 道官方科目一题目
2. 每道题目 SHALL 包含题干、选项（A/B/C/D）、正确答案、答案解析、知识点分类
3. 题目类型 SHALL 支持判断题和单选题两种类型
4. 每道题目 SHALL 关联至少一个章节分类（如：交通信号、安全法规、文明驾驶等）
5. WHEN 题库更新，系统 SHALL 记录题目版本号以便后续同步

---

### REQ-005 顺序练习模式

**User Story:** AS 学员用户，I WANT 按章节顺序逐题练习，SO THAT 系统学习各个知识点

#### Acceptance Criteria

1. WHEN 用户进入顺序练习，系统 SHALL 按章节展示题目列表
2. WHEN 用户选择某个章节，系统 SHALL 从该章节第一题开始展示
3. WHILE 用户答题，系统 SHALL 实时显示当前进度（如：第 15/100 题）
4. WHEN 用户提交答案，系统 SHALL 立即显示正确/错误反馈和答案解析
5. WHEN 用户答错题目，系统 SHALL 自动将该题加入错题集
6. WHILE 用户在章节内，系统 SHALL 提供上一题/下一题导航按钮
7. WHEN 用户完成一个章节，系统 SHALL 显示本章节正确率和用时统计

---

### REQ-006 模拟考试模式

**User Story:** AS 学员用户，I WANT 进行全真模拟考试，SO THAT 检验我的备考水平

#### Acceptance Criteria

1. WHEN 用户进入模拟考试，系统 SHALL 随机抽取 100 道题目（覆盖所有章节）
2. WHEN 考试开始，系统 SHALL 显示倒计时 45 分钟
3. WHILE 考试进行中，系统 SHALL 在页面顶部固定显示剩余时间和当前得分
4. WHEN 剩余时间少于 5 分钟，系统 SHALL 每分钟提醒一次
5. WHEN 考试时间到，系统 SHALL 自动交卷并显示成绩
6. WHEN 用户提前交卷，系统 SHALL 确认后提交并显示成绩
7. IF 考试成绩达到 90 分，系统 SHALL 显示"考试通过"并颁发电子证书
8. IF 考试成绩低于 90 分，系统 SHALL 显示"未通过"并推荐针对性练习
9. 每次模拟考试 SHALL 记录到考试历史，供用户回顾查看

---

### REQ-007 错题集功能

**User Story:** AS 学员用户，I WANT 查看和练习我的错题，SO THAT 针对性地查漏补缺

#### Acceptance Criteria

1. WHEN 用户在练习中答错题目，系统 SHALL 自动将题目加入错题集
2. WHILE 用户访问错题集，系统 SHALL 按错误次数降序排列题目
3. WHEN 用户练习错题，系统 SHALL 提供"已掌握"标记功能
4. IF 用户连续两次答对同一道错题，系统 SHALL 提示可将该题移出错题集
5. WHEN 用户移出错题，系统 SHALL 保留记录并在统计中显示
6. 错题集 SHALL 支持按章节筛选和批量练习功能

---

### REQ-008 收藏夹功能

**User Story:** AS 学员用户，I WANT 收藏重点难点题目，SO THAT 方便日后复习

#### Acceptance Criteria

1. WHILE 用户浏览任何题目，系统 SHALL 提供收藏按钮
2. WHEN 用户点击收藏，系统 SHALL 将题目加入收藏夹
3. WHILE 用户访问收藏夹，系统 SHALL 显示所有收藏的题目
4. WHEN 用户再次点击收藏按钮，系统 SHALL 取消收藏
5. 收藏夹 SHALL 支持按收藏时间排序和批量取消功能

---

### REQ-009 学习进度追踪

**User Story:** AS 学员用户，I WANT 查看我的学习进度统计，SO THAT 了解我的备考情况

#### Acceptance Criteria

1. WHILE 用户访问个人中心，系统 SHALL 显示学习数据概览
2. 学习数据 SHALL 包含：总答题数、正确率、已学章节数、错题数量、模拟考试次数
3. 系统 SHALL 显示学习进度可视化图表（章节完成度环形图）
4. 系统 SHALL 显示最近 7 天学习时长趋势图
5. 系统 SHALL 根据答题情况预估考试通过率
6. WHEN 用户完成模拟考试，系统 SHALL 更新能力雷达图（各知识点掌握程度）

---

### REQ-010 题目解析

**User Story:** AS 学员用户，I WANT 查看每道题目的详细解析，SO THAT 理解知识点

#### Acceptance Criteria

1. WHEN 用户提交答案，系统 SHALL 立即显示正确/错误标识
2. WHEN 答案提交后，系统 SHALL 展示文字解析内容
3. IF 题目涉及交通标志/标线/手势，系统 SHALL 配图说明
4. 解析内容 SHALL 包含相关法规条文引用
5. WHILE 查看解析，系统 SHALL 提供"收藏本题"和"加入错题"快捷操作

---

### REQ-011 章节分类练习

**User Story:** AS 学员用户，I WANT 按章节分类选择练习内容，SO THAT 针对性强化薄弱环节

#### Acceptance Criteria

1. WHEN 用户进入章节练习，系统 SHALL 显示所有章节列表及完成进度
2. 章节分类 SHALL 包含：道路交通安全法律法规、交通信号、安全行车文明驾驶基础知识、机动车驾驶操作相关基础知识
3. 每个章节 SHALL 显示：题目总数、已完成数、正确率
4. WHEN 用户选择章节，系统 SHALL 进入该章节的顺序练习模式
5. WHILE 章节练习中，系统 SHALL 允许切换到其他章节

---

### REQ-012 响应式设计

**User Story:** AS 多端用户，I WANT 在手机和电脑上都能正常使用，SO THAT 随时随地 learning

#### Acceptance Criteria

1. 系统 SHALL 适配主流手机屏幕尺寸（320px - 480px 宽度）
2. 系统 SHALL 适配平板和桌面屏幕（768px - 1920px+ 宽度）
3. WHILE 用户使用手机，系统 SHALL 提供底部导航栏便于单手操作
4. WHILE 用户使用电脑，系统 SHALL 提供更宽裕的布局和鼠标交互优化
5. 系统 SHALL 在设备旋转时自动调整布局方向
6. 系统 SHALL 提供 PWA 支持，允许添加到手机桌面

---

### REQ-013 现代化 UI 设计

**User Story:** AS 视觉用户，I WANT 界面设计精美现代化，SO THAT 获得良好的使用体验

#### Acceptance Criteria

1. 系统 SHALL 使用现代扁平化设计风格
2. 配色方案 SHALL 采用清新明亮的色彩（主色调：交通蓝 #1890FF）
3. 系统 SHALL 使用清晰的字体层级和充足的留白
4. 交互动效 SHALL 流畅自然，响应时间小于 300ms
5. 系统 SHALL 避免过度 AI 化设计元素，采用拟人化图标和插画
6. 系统 SHALL 提供深色模式（Dark Mode）支持
7. 系统 SHA 提供无障碍访问支持（符合 WCAG 2.1 AA 标准）

---

### REQ-014 考试历史记录

**User Story:** AS 学员用户，I WANT 查看我的历史考试成绩，SO THAT 追踪我的进步情况

#### Acceptance Criteria

1. WHEN 用户完成模拟考试，系统 SHALL 保存考试记录到数据库
2. 考试记录 SHALL 包含：考试成绩、用时、日期、各知识点正确率
3. WHILE 用户访问历史成绩，系统 SHALL 按时间倒序显示所有考试记录
4. WHEN 用户点击某次考试，系统 SHALL 显示该次考试的详细答题情况
5. 系统 SHALL 允许用户对比两次考试的成绩变化

---

### REQ-015 数据统计与报表

**User Story:** AS 学员用户和机构管理员，I WANT 查看学习数据统计，SO THAT 了解学习效果

#### Acceptance Criteria

1. 学员用户 SHALL 查看个人学习数据（答题数、正确率趋势、薄弱知识点）
2. 机构管理员 SHALL 查看学员整体统计数据（学员平均正确率、活跃度）
3. 系统 SHALL 支持按时间范围筛选统计数据（最近 7 天/30 天/全部）
4. 系统 SHALL 提供数据导出功能（PDF/Excel 格式）
5. 系统 SHALL 自动生成学习周报并推送给用户

---

## Appendix

### 术语表

| 术语 | 定义 |
|------|------|
| 科目一 | 机动车驾驶员理论考试第一部分 |
| PWA | Progressive Web App，渐进式 Web 应用 |
| WCAG | Web Content Accessibility Guidelines，Web 内容无障碍指南 |

### 相关文档

- 技术设计文档：`.monkeycode/specs/260528-driver-license-exam/design.md`
- 项目架构文档：`.monkeycode/docs/ARCHITECTURE.md`
