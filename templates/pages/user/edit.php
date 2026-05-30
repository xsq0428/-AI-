<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $data['title'] ?? '编辑资料' ?> - 科目一在线考试系统</title>
    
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
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-50 min-h-screen">
    <!-- 顶部导航 -->
    <nav class="bg-white shadow-sm border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="/" class="text-xl font-bold text-primary">科目一在线考试</a>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="/profile" class="text-slate-600 hover:text-primary px-3 py-2 rounded-md text-sm font-medium">
                        返回中心
                    </a>
                    <?php if (isset($_SESSION['user'])): ?>
                        <a href="/logout" class="text-slate-600 hover:text-primary px-3 py-2 rounded-md text-sm font-medium">
                            退出
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- 主要内容 -->
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200">
                <h1 class="text-xl font-bold text-slate-900">编辑个人资料</h1>
            </div>
            
            <div class="p-6">
                <?php if (isset($data['error'])): ?>
                    <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
                        <?= esc_html($data['error']) ?>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($data['success'])): ?>
                    <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
                        <?= esc_html($data['success']) ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="/profile/update" class="space-y-6">
                    <?= csrf_field() ?>
                    
                    <!-- 用户名 -->
                    <div>
                        <label for="username" class="block text-sm font-medium text-slate-700 mb-2">
                            用户名
                        </label>
                        <input type="text" name="username" id="username" 
                               value="<?= esc_html($data['user']['username'] ?? '') ?>"
                               class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                               required>
                    </div>

                    <!-- 手机号 -->
                    <div>
                        <label for="phone" class="block text-sm font-medium text-slate-700 mb-2">
                            手机号
                        </label>
                        <input type="tel" name="phone" id="phone" 
                               value="<?= esc_html($data['user']['phone'] ?? '') ?>"
                               class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                    </div>

                    <!-- 驾校 -->
                    <div>
                        <label for="driving_school" class="block text-sm font-medium text-slate-700 mb-2">
                            驾校名称
                        </label>
                        <input type="text" name="driving_school" id="driving_school" 
                               value="<?= esc_html($data['user']['driving_school'] ?? '') ?>"
                               class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                    </div>

                    <!-- 提交按钮 -->
                    <div class="flex items-center justify-between pt-6 border-t border-slate-200">
                        <a href="/profile" class="text-slate-600 hover:text-slate-800 text-sm font-medium">
                            取消
                        </a>
                        
                        <div class="flex space-x-3">
                            <button type="submit" class="px-6 py-2 bg-primary text-white rounded-lg hover:bg-blue-700 font-medium">
                                保存修改
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
