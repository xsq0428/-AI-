<!-- 个人中心页面 -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- 用户信息卡片 -->
    <div class="bg-gradient-to-r from-blue-800 to-blue-600 rounded-2xl p-8 text-white mb-8">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <?php if (!empty($user['avatar'])): ?>
                <img src="<?= htmlspecialchars($user['avatar']) ?>" alt="用户头像" class="w-20 h-20 rounded-full border-4 border-white">
                <?php else: ?>
                <div class="w-20 h-20 rounded-full border-4 border-white bg-white bg-opacity-20 flex items-center justify-center">
                    <i data-lucide="user" class="w-10 h-10 text-white"></i>
                </div>
                <?php endif; ?>
                <div>
                    <h1 class="text-2xl font-bold"><?= htmlspecialchars($user['nickname']) ?></h1>
                    <p class="text-blue-100 mt-1">
                        学习天数：<?= $stats['learning_days'] ?> 天 | 
                        注册时间：<?= date('Y-m-d', strtotime($user['created_at'])) ?>
                    </p>
                </div>
            </div>
            <a href="/profile/edit" class="bg-white bg-opacity-20 hover:bg-opacity-30 px-4 py-2 rounded-lg font-medium transition-all cursor-pointer backdrop-blur-sm">
                <i data-lucide="edit-2" class="w-5 h-5 inline mr-1"></i>
                编辑资料
            </a>
        </div>
    </div>
    
    <!-- 统计卡片 -->
    <div class="grid md:grid-cols-5 gap-6 mb-8">
        <div class="bg-white rounded-xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i data-lucide="file-text" class="w-6 h-6 text-blue-600"></i>
                </div>
            </div>
            <div class="text-2xl font-bold text-slate-900"><?= $stats['total_answers'] ?></div>
            <div class="text-sm text-slate-600 mt-1">总答题数</div>
        </div>
        
        <div class="bg-white rounded-xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                    <i data-lucide="check-circle" class="w-6 h-6 text-green-600"></i>
                </div>
            </div>
            <div class="text-2xl font-bold text-slate-900"><?= $stats['accuracy'] ?>%</div>
            <div class="text-sm text-slate-600 mt-1">正确率</div>
        </div>
        
        <div class="bg-white rounded-xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center">
                    <i data-lucide="circle-x" class="w-6 h-6 text-amber-600"></i>
                </div>
            </div>
            <div class="text-2xl font-bold text-slate-900"><?= $stats['wrong_count'] ?></div>
            <div class="text-sm text-slate-600 mt-1">待复习错题</div>
        </div>
        
        <div class="bg-white rounded-xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i data-lucide="heart" class="w-6 h-6 text-purple-600"></i>
                </div>
            </div>
            <div class="text-2xl font-bold text-slate-900"><?= $stats['favorite_count'] ?></div>
            <div class="text-sm text-slate-600 mt-1">收藏题目</div>
        </div>
        
        <div class="bg-white rounded-xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-pink-100 rounded-lg flex items-center justify-center">
                    <i data-lucide="trophy" class="w-6 h-6 text-pink-600"></i>
                </div>
            </div>
            <div class="text-2xl font-bold text-slate-900"><?= $stats['best_score'] ?></div>
            <div class="text-sm text-slate-600 mt-1">最佳成绩</div>
        </div>
    </div>
    
    <!-- 学习趋势 + 章节进度 -->
    <div class="grid md:grid-cols-2 gap-8 mb-8">
        <!-- 学习趋势 -->
        <div class="bg-white rounded-2xl p-6 shadow-sm">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-semibold text-slate-900">学习趋势</h2>
                <span class="text-sm text-slate-500">最近 7 天</span>
            </div>
            
            <?php if (empty($trend)): ?>
            <div class="text-center py-8">
                <i data-lucide="bar-chart-3" class="w-12 h-12 text-slate-300 mx-auto mb-3"></i>
                <p class="text-slate-500">暂无学习数据</p>
                <p class="text-sm text-slate-400 mt-1">开始学习来记录你的进步吧！</p>
            </div>
            <?php else: ?>
            <div class="h-48 flex items-end justify-between space-x-2">
                <?php foreach ($trend as $item): ?>
                <div class="flex-1 flex flex-col items-center">
                    <div class="w-full bg-blue-200 rounded-t-lg relative group" 
                         style="height: <?= min($item['count'] * 2, 150) ?>px">
                        <div class="absolute -top-8 left-1/2 transform -translate-x-1/2 text-xs text-slate-600 opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">
                            <?= $item['count'] ?> 题
                        </div>
                    </div>
                    <div class="text-xs text-slate-500 mt-2"><?= $item['date'] ?></div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- 章节进度 -->
        <div class="bg-white rounded-2xl p-6 shadow-sm overflow-hidden">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-semibold text-slate-900">章节进度</h2>
                <a href="/practice/chapters" class="text-blue-600 hover:text-blue-700 text-sm font-medium cursor-pointer">
                    查看全部 →
                </a>
            </div>
            
            <?php if (empty($progress)): ?>
            <div class="text-center py-8">
                <i data-lucide="book" class="w-12 h-12 text-slate-300 mx-auto mb-3"></i>
                <p class="text-slate-500">暂无学习进度</p>
                <p class="text-sm text-slate-400 mt-1">开始章节练习来记录进度吧！</p>
            </div>
            <?php else: ?>
            <div class="space-y-4 max-h-64 overflow-y-auto">
                <?php foreach (array_slice($progress, 0, 5) as $item): ?>
                <div>
                    <div class="flex justify-between items-center mb-2">
                        <span class="font-medium text-slate-900"><?= htmlspecialchars($item['chapter_name']) ?></span>
                        <span class="text-sm text-slate-600"><?= $item['completed_questions'] ?> 题</span>
                    </div>
                    <div class="w-full h-2 bg-slate-200 rounded-full overflow-hidden">
                        <?php
                        $chapterTotal = 0; // 需要从章节表获取
                        $percentage = $chapterTotal > 0 ? round(($item['completed_questions'] / $chapterTotal) * 100) : 0;
                        ?>
                        <div class="h-full bg-green-600 rounded-full" style="width: <?= $percentage ?>%"></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- 快捷操作 -->
    <div class="grid md:grid-cols-3 gap-6">
        <a href="/exam" class="bg-gradient-to-br from-green-500 to-green-600 rounded-2xl p-6 text-white shadow-sm hover:shadow-lg transition-all cursor-pointer no-underline">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center">
                    <i data-lucide="clipboard-check" class="w-7 h-7 text-white"></i>
                </div>
                <i data-lucide="arrow-right" class="w-6 h-6 text-white"></i>
            </div>
            <h3 class="text-lg font-semibold mb-1">模拟考试</h3>
            <p class="text-green-100 text-sm">全真模拟考试环境</p>
        </a>
        
        <a href="/profile/wrong-questions" class="bg-gradient-to-br from-amber-500 to-amber-600 rounded-2xl p-6 text-white shadow-sm hover:shadow-lg transition-all cursor-pointer no-underline">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center">
                    <i data-lucide="circle-x" class="w-7 h-7 text-white"></i>
                </div>
                <i data-lucide="arrow-right" class="w-6 h-6 text-white"></i>
            </div>
            <h3 class="text-lg font-semibold mb-1">错题集</h3>
            <p class="text-amber-100 text-sm"><?= $stats['wrong_count'] ?> 道待复习</p>
        </a>
        
        <a href="/profile/favorites" class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl p-6 text-white shadow-sm hover:shadow-lg transition-all cursor-pointer no-underline">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center">
                    <i data-lucide="heart" class="w-7 h-7 text-white"></i>
                </div>
                <i data-lucide="arrow-right" class="w-6 h-6 text-white"></i>
            </div>
            <h3 class="text-lg font-semibold mb-1">收藏夹</h3>
            <p class="text-purple-100 text-sm"><?= $stats['favorite_count'] ?> 道收藏题</p>
        </a>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    lucide.createIcons();
});
</script>
