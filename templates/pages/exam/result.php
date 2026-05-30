<!-- 考试结果页面 -->
<div class="max-w-4xl mx-auto px-4 py-8">
    <!-- 成绩展示 -->
    <div class="bg-white rounded-2xl shadow-sm p-8 text-center mb-8">
        <!-- 结果图标 -->
        <div class="inline-flex items-center justify-center w-24 h-24 rounded-full mb-6
            <?= $passed ? 'bg-green-100' : 'bg-amber-100' ?>">
            <?php if ($passed): ?>
            <i data-lucide="trophy" class="w-12 h-12 text-green-600"></i>
            <?php else: ?>
            <i data-lucide="trending-up" class="w-12 h-12 text-amber-600"></i>
            <?php endif; ?>
        </div>
        
        <!-- 考试结果 -->
        <?php if ($passed): ?>
        <h1 class="text-3xl font-bold text-green-600 mb-2">🎉 考试通过！</h1>
        <p class="text-slate-600 mb-6">恭喜你成功通过模拟考试，继续保持！</p>
        <?php else: ?>
        <h1 class="text-3xl font-bold text-amber-600 mb-2">继续加油！</h1>
        <p class="text-slate-600 mb-6">虽然这次没通过，但不要气馁，多加练习一定能通过！</p>
        <?php endif; ?>
        
        <!-- 分数展示 -->
        <div class="bg-slate-50 rounded-xl p-6 mb-6">
            <div class="text-6xl font-bold 
                <?= $score >= 90 ? 'text-green-600' : 'text-amber-600' ?> mb-2">
                <?= $score ?>
            </div>
            <div class="text-slate-600">总分 100 分</div>
        </div>
        
        <!-- 详细统计 -->
        <div class="grid md:grid-cols-3 gap-4 mb-8">
            <div class="bg-green-50 rounded-xl p-4">
                <div class="text-2xl font-bold text-green-600 mb-1"><?= $exam['correct_count'] ?></div>
                <div class="text-sm text-slate-600">答对题数</div>
            </div>
            <div class="bg-red-50 rounded-xl p-4">
                <div class="text-2xl font-bold text-red-600 mb-1"><?= $exam['wrong_count'] ?></div>
                <div class="text-sm text-slate-600">答错题数</div>
            </div>
            <div class="bg-blue-50 rounded-xl p-4">
                <div class="text-2xl font-bold text-blue-600 mb-1">
                    <?= gmdate('i 分 s 秒', $exam['time_spent']) ?>
                </div>
                <div class="text-sm text-slate-600">考试用时</div>
            </div>
        </div>
        
        <!-- 操作按钮 -->
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="/exam/analysis/<?= $exam['id'] ?>" 
               class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-semibold hover:shadow-lg transition-all inline-flex items-center justify-center cursor-pointer">
                <i data-lucide="list" class="w-5 h-5 mr-2"></i>
                查看解析
            </a>
            <a href="/exam/start" 
               class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-lg font-semibold hover:shadow-lg transition-all inline-flex items-center justify-center cursor-pointer">
                <i data-lucide="refresh-cw" class="w-5 h-5 mr-2"></i>
                再考一次
            </a>
            <a href="/exam/history" 
               class="bg-white border-2 border-slate-300 hover:bg-slate-50 text-slate-700 px-8 py-3 rounded-lg font-semibold transition-all inline-flex items-center justify-center cursor-pointer">
                <i data-lucide="history" class="w-5 h-5 mr-2"></i>
                查看历史
            </a>
        </div>
    </div>
    
    <!-- 各章节正确率 -->
    <?php if (!empty($exam['chapter_stats'])): ?>
    <div class="bg-white rounded-2xl p-6 shadow-sm mb-8">
        <h2 class="text-xl font-semibold text-slate-900 mb-6">各章节正确率</h2>
        <div class="space-y-4">
            <?php foreach ($exam['chapter_stats'] as $stat): ?>
            <div>
                <div class="flex justify-between items-center mb-2">
                    <span class="font-medium text-slate-900"><?= htmlspecialchars($stat['chapter_name']) ?></span>
                    <span class="text-sm text-slate-600"><?= $stat['correct'] ?>/<?= $stat['total'] ?></span>
                </div>
                <div class="w-full h-2 bg-slate-200 rounded-full overflow-hidden">
                    <?php $percentage = round(($stat['correct'] / $stat['total']) * 100); ?>
                    <div class="h-full 
                        <?= $percentage >= 80 ? 'bg-green-500' : ($percentage >= 60 ? 'bg-amber-500' : 'bg-red-500') ?> 
                        rounded-full" 
                        style="width: <?= $percentage ?>%"></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- 学习建议 -->
    <?php if (!$passed): ?>
    <div class="bg-amber-50 border border-amber-200 rounded-2xl p-6">
        <div class="flex items-start">
            <i data-lucide="lightbulb" class="w-6 h-6 text-amber-600 mr-3 mt-0.5"></i>
            <div>
                <h3 class="font-semibold text-slate-900 mb-2">针对性建议</h3>
                <ul class="text-sm text-slate-700 space-y-2">
                    <li>1. 分析本次考试的错题，重点复习相关知识点</li>
                    <li>2. 对于正确率较低的章节，进行专项练习</li>
                    <li>3. 多做模拟考试，提高答题速度和准确率</li>
                    <li>4. 保持良好的心态，不要急于求成</li>
                </ul>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    lucide.createIcons();
});
</script>
