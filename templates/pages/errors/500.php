<!-- 500 错误页面 -->
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 - 服务器错误</title>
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
    <!-- 错误提示框 -->
    <div class="max-w-md w-full mx-4">
        <div class="bg-white rounded-2xl shadow-xl p-8 text-center">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-red-100 rounded-full mb-6">
                <i data-lucide="alert-triangle" class="w-10 h-10 text-red-600"></i>
            </div>
            
            <h1 class="text-4xl font-bold text-slate-900 mb-2">500</h1>
            <h2 class="text-2xl font-semibold text-slate-900 mb-4">服务器出错了</h2>
            <p class="text-slate-600 mb-6">
                抱歉，服务器遇到了一个问题。请稍后重试。
            </p>
            
            <div class="flex flex-col gap-3">
                <button onclick="window.location.reload()" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold hover:shadow-lg transition-all duration-200 flex items-center justify-center cursor-pointer">
                    <i data-lucide="refresh-cw" class="w-5 h-5 mr-2"></i>
                    刷新页面
                </button>
                <a href="/" class="w-full bg-white border-2 border-blue-600 text-blue-600 px-6 py-3 rounded-lg font-semibold hover:bg-blue-50 transition-all duration-200 flex items-center justify-center cursor-pointer">
                    <i data-lucide="home" class="w-5 h-5 mr-2"></i>
                    返回首页
                </a>
            </div>
            
            <?php if (getenv('APP_DEBUG') === 'true' && isset($error)): ?>
            <div class="mt-6 pt-6 border-t border-slate-200 text-left">
                <details class="text-sm">
                    <summary class="text-slate-500 cursor-pointer mb-2">错误详情（开发环境）</summary>
                    <div class="bg-slate-100 rounded-lg p-4 mt-2 text-xs font-mono text-red-600 overflow-x-auto">
                        <?= htmlspecialchars($error) ?>
                    </div>
                </details>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- 帮助提示 -->
        <div class="mt-6 text-center text-sm text-slate-500">
            <p>如果问题持续，请联系管理员</p>
            <a href="mailto:support@example.com" class="text-blue-600 hover:underline mt-1 block">
                support@example.com
            </a>
        </div>
    </div>
    
    <script>
        lucide.createIcons();
    </script>
</body>
</html>
