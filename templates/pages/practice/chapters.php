<!-- 章节选择页面 -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- 页面标题 -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-900 mb-2">章节练习</h1>
        <p class="text-slate-600">
            选择章节开始系统学习，夯实基础知识
        </p>
    </div>
    
    <!-- 章节列表 -->
    <div class="grid md:grid-cols-2 gap-6">
        <?php foreach ($chapters as $chapter): ?>
        <a href="/practice/chapter/<?= $chapter['id'] ?>" class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-xl transition-shadow cursor-pointer block no-underline">
            <div class="flex items-start justify-between mb-4">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center
                        <?= isset($chapter['completed']) && $chapter['completed'] ? 'bg-green-100' : 'bg-blue-100' ?>
                    ">
                        <?php if (isset($chapter['completed']) && $chapter['completed']): ?>
                            <i data-lucide="check-circle" class="w-7 h-7 text-green-600"></i>
                        <?php else: ?>
                            <i data-lucide="book-open" class="w-7 h-7 text-blue-600"></i>
                        <?php endif; ?>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-slate-900">
                            <?= htmlspecialchars($chapter['name']) ?>
                        </h3>
                        <p class="text-sm text-slate-500 mt-1">
                            <?= isset($chapter['total_questions']) ? $chapter['total_questions'] : 0 ?> 道题
                        </p>
                    </div>
                </div>
                <div class="text-right">
                    <?php if (isset($chapter['progress']) && $chapter['progress'] > 0): ?>
                    <div class="text-2xl font-bold text-blue-600">
                        <?= $chapter['progress'] ?>%
                    </div>
                    <div class="text-xs text-slate-500 mt-1">
                        <?= isset($chapter['completed_count']) ? $chapter['completed_count'] : 0 ?>/<?= isset($chapter['total_questions']) ? $chapter['total_questions'] : 0 ?>
                    </div>
                    <?php else: ?>
                    <div class="text-sm text-slate-400">未开始</div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- 进度条 -->
            <?php if (isset($chapter['progress']) && $chapter['progress'] > 0): ?>
            <div class="w-full h-2 bg-slate-200 rounded-full overflow-hidden">
                <div class="h-full bg-gradient-to-r from-blue-500 to-blue-600 rounded-full" 
                     style="width: <?= $chapter['progress'] ?>%"></div>
            </div>
            <?php else: ?>
            <div class="w-full h-2 bg-slate-100 rounded-full"></div>
            <?php endif; ?>
            
            <!-- 章节描述 -->
            <?php if (!empty($chapter['description'])): ?>
            <p class="text-sm text-slate-600 mt-4 line-clamp-2">
                <?= htmlspecialchars($chapter['description']) ?>
            </p>
            <?php endif; ?>
        </a>
        <?php endforeach; ?>
    </div>
    
    <!-- 学习建议 -->
    <div class="mt-8 bg-blue-50 rounded-2xl p-6">
        <div class="flex items-start">
            <i data-lucide="lightbulb" class="w-6 h-6 text-blue-600 mr-3 mt-0.5"></i>
            <div>
                <h3 class="font-semibold text-slate-900 mb-2">学习建议</h3>
                <ul class="text-sm text-slate-700 space-y-2">
                    <li>1. 建议按照章节顺序依次学习，夯实基础</li>
                    <li>2. 每完成一个章节后，可以进行章节测试检验学习效果</li>
                    <li>3. 错题会自动收录到错题集，方便后续复习</li>
                    <li>4. 完成所有章节后，可以进行模拟考试全面检验</li>
                </ul>
            </div>
        </div>
    </div>
    
    <!-- 统计数据 -->
    <div class="mt-8 grid md:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i data-lucide="book" class="w-6 h-6 text-blue-600"></i>
                </div>
                <span class="text-xs font-medium text-green-600">全部章节</span>
            </div>
            <div class="text-2xl font-bold text-slate-900"><?= count($chapters) ?></div>
            <div class="text-sm text-slate-600 mt-1">章节总数</div>
        </div>
        
        <div class="bg-white rounded-xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                    <i data-lucide="check-circle" class="w-6 h-6 text-green-600"></i>
                </div>
                <span class="text-xs font-medium text-green-600">已完成</span>
            </div>
            <div class="text-2xl font-bold text-slate-900"><?= isset($completedCount) ? $completedCount : 0 ?></div>
            <div class="text-sm text-slate-600 mt-1">完成章节数</div>
        </div>
        
        <div class="bg-white rounded-xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center">
                    <i data-lucide="file-text" class="w-6 h-6 text-amber-600"></i>
                </div>
                <span class="text-xs font-medium text-amber-600">进行中</span>
            </div>
            <div class="text-2xl font-bold text-slate-900"><?= isset($inProgressCount) ? $inProgressCount : 0 ?></div>
            <div class="text-sm text-slate-600 mt-1">学习中的章节</div>
        </div>
        
        <div class="bg-white rounded-xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i data-lucide="percent" class="w-6 h-6 text-purple-600"></i>
                </div>
                <span class="text-xs font-medium text-purple-600">正确率</span>
            </div>
            <div class="text-2xl font-bold text-slate-900"><?= isset($averageAccuracy) ? $averageAccuracy : 0 ?>%</div>
            <div class="text-sm text-slate-600 mt-1">平均正确率</div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    lucide.createIcons();
});
</script>
