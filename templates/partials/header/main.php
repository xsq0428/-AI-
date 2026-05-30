<?php
/**
 * 头部导航局部模板
 */
?>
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
            <?php if ($user): ?>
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
