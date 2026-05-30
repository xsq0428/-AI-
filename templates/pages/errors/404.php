<!-- 404 错误页面 -->
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - 页面未找到</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Microsoft YaHei', sans-serif;
        }
        .gradient-bg {
            background: linear-gradient(135deg, #1E40AF 0%, #3B82F6 100%);
        }
    </style>
</head>
<body class="bg-slate-50 flex items-center justify-center min-h-screen">
    <div class="text-center px-4">
        <div class="inline-flex items-center justify-center w-24 h-24 gradient-bg rounded-full mb-6">
            <i data-lucide="file-x" class="w-12 h-12 text-white"></i>
        </div>
        
        <h1 class="text-9xl font-bold text-slate-900 mb-4">404</h1>
        <h2 class="text-3xl font-bold text-slate-900 mb-4">页面未找到</h2>
        <p class="text-slate-600 text-lg mb-8 max-w-md mx-auto">
            抱歉，您访问的页面不存在或已被移除。请检查 URL 或返回首页。
        </p>
        
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="/" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-semibold hover:shadow-lg transition-all duration-200 inline-flex items-center cursor-pointer">
                <i data-lucide="home" class="w-5 h-5 mr-2"></i>
                返回首页
            </a>
            <a href="/practice" class="bg-white border-2 border-blue-600 text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-blue-50 transition-all duration-200 inline-flex items-center cursor-pointer">
                <i data-lucide="book-open" class="w-5 h-5 mr-2"></i>
                开始练习
            </a>
        </div>
        
        <!-- 快捷链接 -->
        <div class="mt-12 pt-8 border-t border-slate-200">
            <p class="text-sm text-slate-500 mb-4">热门功能</p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="/login" class="text-sm text-slate-600 hover:text-blue-600 transition-colors cursor-pointer">登录</a>
                <span class="text-slate-300">|</span>
                <a href="/register" class="text-sm text-slate-600 hover:text-blue-600 transition-colors cursor-pointer">注册</a>
                <span class="text-slate-300">|</span>
                <a href="/exam" class="text-sm text-slate-600 hover:text-blue-600 transition-colors cursor-pointer">模拟考试</a>
                <span class="text-slate-300">|</span>
                <a href="/profile" class="text-sm text-slate-600 hover:text-blue-600 transition-colors cursor-pointer">学习进度</a>
            </div>
        </div>
    </div>
    
    <script>
        lucide.createIcons();
    </script>
</body>
</html>
