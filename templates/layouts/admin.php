<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?=$title?> - 科目一在线考试系统</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Open+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    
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
    
    <style>
        body { font-family: 'Open Sans', 'Microsoft YaHei', sans-serif; }
        h1, h2, h3, h4, h5, h6 { font-family: 'Poppins', 'Microsoft YaHei', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #1E40AF 0%, #3B82F6 100%); }
    </style>
</head>
<body class="bg-slate-50">
    <div class="flex min-h-screen">
        <!-- 侧边栏 -->
        <aside class="w-64 bg-slate-900 text-white fixed h-full">
            <div class="p-6">
                <h1 class="text-xl font-bold">管理后台</h1>
                <p class="text-xs text-slate-400 mt-1">科目一考试系统</p>
            </div>
            
            <nav class="mt-6">
                <a href="/admin" class="flex items-center gap-3 px-6 py-3 text-slate-300 hover:bg-slate-800 hover:text-white transition-colors">
                    <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                    <span>控制台</span>
                </a>
                <a href="/admin/students" class="flex items-center gap-3 px-6 py-3 text-slate-300 hover:bg-slate-800 hover:text-white transition-colors">
                    <i data-lucide="users" class="w-5 h-5"></i>
                    <span>学员管理</span>
                </a>
                <a href="/admin/questions" class="flex items-center gap-3 px-6 py-3 text-slate-300 hover:bg-slate-800 hover:text-white transition-colors">
                    <i data-lucide="book-open" class="w-5 h-5"></i>
                    <span>题库管理</span>
                </a>
                <a href="/admin/exam-records" class="flex items-center gap-3 px-6 py-3 text-slate-300 hover:bg-slate-800 hover:text-white transition-colors">
                    <i data-lucide="clipboard-list" class="w-5 h-5"></i>
                    <span>考试记录</span>
                </a>
                <a href="/admin/statistics" class="flex items-center gap-3 px-6 py-3 text-slate-300 hover:bg-slate-800 hover:text-white transition-colors">
                    <i data-lucide="bar-chart-3" class="w-5 h-5"></i>
                    <span>数据统计</span>
                </a>
            </nav>
            
            <div class="absolute bottom-0 w-full p-6 border-t border-slate-800">
                <a href="/" class="flex items-center gap-2 text-slate-400 hover:text-white text-sm">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    <span>返回前台</span>
                </a>
            </div>
        </aside>

        <!-- 主内容区 -->
        <main class="ml-64 flex-1">
            <?=$this->section('content')?>
        </main>
    </div>
    
    <script>
        lucide.createIcons();
    </script>
</body>
</html>
