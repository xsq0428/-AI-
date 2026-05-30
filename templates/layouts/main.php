<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title . ' - ' : '' ?>科目一在线考试系统</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Open+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <!-- Tailwind 配置 -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        heading: ['Poppins', 'Microsoft YaHei', 'sans-serif'],
                        body: ['Open Sans', 'Microsoft YaHei', 'sans-serif'],
                    },
                    colors: {
                        primary: '#1E40AF',
                        secondary: '#3B82F6',
                        success: '#10B981',
                        error: '#EF4444',
                        warning: '#F59E0B',
                    }
                }
            }
        }
    </script>
    
    <!-- 自定义样式 -->
    <style>
        body {
            font-family: 'Open Sans', 'Microsoft YaHei', sans-serif;
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Poppins', 'Microsoft YaHei', sans-serif;
        }
        .gradient-bg {
            background: linear-gradient(135deg, #1E40AF 0%, #3B82F6 100%);
        }
        .option-card {
            transition: all 0.2s ease;
        }
        .option-card:hover {
            border-color: #3B82F6;
            background-color: #EFF6FF;
        }
    </style>
    
    <!-- CSRF Token -->
    <?php if (function_exists('csrf_meta')): ?>
        <?= csrf_meta() ?>
    <?php endif; ?>
</head>
<body class="bg-slate-50 flex flex-col min-h-screen">
    <!-- 导航栏 -->
    <nav class="bg-white shadow-md fixed w-full top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <a href="/" class="flex items-center space-x-3">
                    <div class="w-10 h-10 gradient-bg rounded-lg flex items-center justify-center">
                        <i data-lucide="book-open" class="w-6 h-6 text-white"></i>
                    </div>
                    <span class="text-xl font-bold text-slate-900">科目一在线考试</span>
                </a>
                
                <!-- 桌面端导航 -->
                <?php if (isset($user) && $user): ?>
                <div class="hidden md:flex items-center space-x-8">
                    <a href="/practice" class="text-slate-600 hover:text-blue-600 transition-colors font-medium">在线练习</a>
                    <a href="/exam" class="text-slate-600 hover:text-blue-600 transition-colors font-medium">模拟考试</a>
                    <a href="/profile/wrong-questions" class="text-slate-600 hover:text-blue-600 transition-colors font-medium">错题集</a>
                    <a href="/profile" class="text-slate-600 hover:text-blue-600 transition-colors font-medium">学习进度</a>
                </div>
                
                <!-- 用户菜单 -->
                <div class="flex items-center space-x-4">
                    <div class="flex items-center space-x-2">
                        <?php if (!empty($user['avatar'])): ?>
                            <img src="<?= htmlspecialchars($user['avatar']) ?>" alt="用户头像" class="w-10 h-10 rounded-full bg-slate-200">
                        <?php else: ?>
                            <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                                <i data-lucide="user" class="w-6 h-6 text-blue-600"></i>
                            </div>
                        <?php endif; ?>
                        <span class="font-medium text-slate-900 hidden md:block"><?= htmlspecialchars($user['nickname']) ?></span>
                    </div>
                    <a href="/logout" class="text-sm text-slate-600 hover:text-red-600 transition-colors">退出</a>
                </div>
                <?php else: ?>
                <div class="hidden md:flex items-center space-x-4">
                    <a href="/login" class="text-slate-600 hover:text-blue-600 transition-colors font-medium">登录</a>
                    <a href="/register" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-lg font-medium transition-all duration-200 hover:shadow-lg">
                        免费注册
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- 主内容区 -->
    <main class="flex-1 pt-16">
        <?= $content ?>
    </main>

    <!-- 底部 -->
    <footer class="bg-slate-900 text-white py-12 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center">
                            <i data-lucide="book-open" class="w-6 h-6 text-white"></i>
                        </div>
                        <span class="text-lg font-bold">科目一在线考试</span>
                    </div>
                    <p class="text-slate-400 text-sm">
                        专业驾考题库，助您轻松通过科目一
                    </p>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">学习功能</h4>
                    <ul class="space-y-2 text-slate-400 text-sm">
                        <li><a href="/practice" class="hover:text-white transition-colors">顺序练习</a></li>
                        <li><a href="/exam" class="hover:text-white transition-colors">模拟考试</a></li>
                        <li><a href="/profile/wrong-questions" class="hover:text-white transition-colors">错题集</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">帮助中心</h4>
                    <ul class="space-y-2 text-slate-400 text-sm">
                        <li><a href="#" class="hover:text-white transition-colors">常见问题</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">使用说明</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">联系我们</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">法律信息</h4>
                    <ul class="space-y-2 text-slate-400 text-sm">
                        <li><a href="#" class="hover:text-white transition-colors">用户协议</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">隐私政策</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-slate-800 mt-8 pt-8 text-center text-slate-400 text-sm">
                © <?= date('Y') ?> 科目一在线考试系统。All rights reserved.
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        // 初始化图标
        lucide.createIcons();
        
        // 自动隐藏提示消息（如果有）
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 300);
            });
        }, 5000);
    </script>
</body>
</html>
