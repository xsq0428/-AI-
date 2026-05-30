<!-- 模拟考试首页 -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- 页面标题 -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-900 mb-2">模拟考试</h1>
        <p class="text-slate-600">
            全真模拟考试环境，提前适应考试节奏
        </p>
    </div>
    
    <!-- 考试规则 -->
    <div class="bg-amber-50 border border-amber-200 rounded-2xl p-6 mb-8">
        <div class="flex items-start">
            <i data-lucide="info" class="w-6 h-6 text-amber-600 mr-3 mt-0.5"></i>
            <div>
                <h2 class="font-semibold text-slate-900 mb-2">考试规则</h2>
                <ul class="text-sm text-slate-700 space-y-1">
                    <li>1. 考试共 100 道题，包括判断题和单选题</li>
                    <li>2. 考试时间 45 分钟，倒计时结束自动交卷</li>
                    <li>3. 满分 100 分，90 分及以上为通过</li>
                    <li>4. 答题过程中可随时查看剩余时间和答题进度</li>
                    <li>5. 交卷后可查看详细成绩和答案解析</li>
                </ul>
            </div>
        </div>
    </div>
    
    <!-- 开始考试按钮 -->
    <div class="text-center mb-12">
        <button onclick="startExam()" 
                class="bg-green-600 hover:bg-green-700 text-white px-12 py-4 rounded-xl font-semibold text-lg hover:shadow-lg transition-all duration-200 flex items-center justify-center mx-auto cursor-pointer">
            <i data-lucide="play" class="w-6 h-6 mr-2"></i>
            开始考试
        </button>
        <p class="text-sm text-slate-500 mt-2">
            考试过程中请勿刷新页面或关闭浏览器
        </p>
    </div>
    
    <!-- 统计卡片 -->
    <div class="grid md:grid-cols-4 gap-6 mb-12">
        <div class="bg-white rounded-xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i data-lucide="clipboard-list" class="w-6 h-6 text-blue-600"></i>
                </div>
                <span class="text-xs font-medium text-slate-400">考试次数</span>
            </div>
            <div class="text-2xl font-bold text-slate-900"><?= $totalExams ?? 0 ?></div>
            <div class="text-sm text-slate-600 mt-1">总考试次数</div>
        </div>
        
        <div class="bg-white rounded-xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                    <i data-lucide="trophy" class="w-6 h-6 text-green-600"></i>
                </div>
                <span class="text-xs font-medium text-green-600">最佳成绩</span>
            </div>
            <div class="text-2xl font-bold text-slate-900"><?= $bestScore ?? 0 ?></div>
            <div class="text-sm text-slate-600 mt-1">历史最高分</div>
        </div>
        
        <div class="bg-white rounded-xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center">
                    <i data-lucide="percent" class="w-6 h-6 text-amber-600"></i>
                </div>
                <span class="text-xs font-medium text-amber-600">通过率</span>
            </div>
            <div class="text-2xl font-bold text-slate-900"><?= $passRate ?? 0 ?>%</div>
            <div class="text-sm text-slate-600 mt-1">考试通过率</div>
        </div>
        
        <div class="bg-white rounded-xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i data-lucide="target" class="w-6 h-6 text-purple-600"></i>
                </div>
                <span class="text-xs font-medium text-purple-600">及格分数</span>
            </div>
            <div class="text-2xl font-bold text-slate-900">90</div>
            <div class="text-sm text-slate-600 mt-1">分</div>
        </div>
    </div>
    
    <!-- 最近考试记录 -->
    <div class="bg-white rounded-2xl p-6 shadow-sm">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-semibold text-slate-900">最近考试记录</h2>
            <a href="/exam/history" class="text-blue-600 hover:text-blue-700 text-sm font-medium cursor-pointer">
                查看全部 →
            </a>
        </div>
        
        <?php if (empty($recentExams)): ?>
        <div class="text-center py-8">
            <i data-lucide="inbox" class="w-12 h-12 text-slate-300 mx-auto mb-3"></i>
            <p class="text-slate-500">暂无考试记录</p>
            <p class="text-sm text-slate-400 mt-1">开始第一次模拟考试吧！</p>
        </div>
        <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="border-b border-slate-200">
                    <tr>
                        <th class="text-left py-3 px-4 font-medium text-slate-600 text-sm">考试日期</th>
                        <th class="text-left py-3 px-4 font-medium text-slate-600 text-sm">得分</th>
                        <th class="text-left py-3 px-4 font-medium text-slate-600 text-sm">正确/总题</th>
                        <th class="text-left py-3 px-4 font-medium text-slate-600 text-sm">用时</th>
                        <th class="text-left py-3 px-4 font-medium text-slate-600 text-sm">结果</th>
                        <th class="text-left py-3 px-4 font-medium text-slate-600 text-sm">操作</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentExams as $exam): ?>
                    <tr class="border-b border-slate-100 hover:bg-slate-50">
                        <td class="py-3 px-4 text-sm text-slate-900">
                            <?= date('Y-m-d H:i', strtotime($exam['created_at'])) ?>
                        </td>
                        <td class="py-3 px-4 text-sm font-semibold 
                            <?= $exam['score'] >= 90 ? 'text-green-600' : 'text-amber-600' ?>">
                            <?= $exam['score'] ?>
                        </td>
                        <td class="py-3 px-4 text-sm text-slate-700">
                            <?= $exam['correct_count'] ?>/<?= $exam['total_questions'] ?>
                        </td>
                        <td class="py-3 px-4 text-sm text-slate-700">
                            <?= gmdate('i 分 s 秒', $exam['time_spent']) ?>
                        </td>
                        <td class="py-3 px-4">
                            <span class="px-3 py-1 text-xs font-medium rounded-full
                                <?= $exam['passed'] ? 'text-green-600 bg-green-100' : 'text-amber-600 bg-amber-100' ?>">
                                <?= $exam['passed'] ? '通过' : '未通过' ?>
                            </span>
                        </td>
                        <td class="py-3 px-4">
                            <a href="/exam/result/<?= $exam['id'] ?>" 
                               class="text-blue-600 hover:text-blue-700 text-sm font-medium cursor-pointer">
                                查看
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
    
    <!-- 学习建议 -->
    <div class="mt-8 bg-blue-50 rounded-2xl p-6">
        <div class="flex items-start">
            <i data-lucide="lightbulb" class="w-6 h-6 text-blue-600 mr-3 mt-0.5"></i>
            <div>
                <h3 class="font-semibold text-slate-900 mb-2">考试技巧</h3>
                <ul class="text-sm text-slate-700 space-y-2">
                    <li>1. 考前充分休息，保持良好的精神状态</li>
                    <li>2. 仔细阅读题目，特别是"不正确"、"错误"等否定词</li>
                    <li>3. 遇到难题先跳过，完成所有题目后再回来检查</li>
                    <li>4. 注意控制时间，建议在 40 分钟内完成，留 5 分钟检查</li>
                    <li>5. 相信第一直觉，不要轻易修改答案</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
function startExam() {
    if (confirm('考试开始后将在 45 分钟内完成 100 道题目，确定开始吗？')) {
        window.location.href = '/exam/start';
    }
}

document.addEventListener('DOMContentLoaded', function() {
    lucide.createIcons();
});
</script>
