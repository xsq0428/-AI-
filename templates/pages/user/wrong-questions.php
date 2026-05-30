<!-- 错题集页面 -->
<div class="max-w-5xl mx-auto px-4 py-8">
    <!-- 页面标题 -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-900 mb-2">错题集</h1>
        <p class="text-slate-600">
            针对性强化练习，消灭知识盲点
        </p>
    </div>
    
    <!-- 统计卡片 -->
    <div class="grid md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center">
                    <i data-lucide="circle-x" class="w-6 h-6 text-amber-600"></i>
                </div>
            </div>
            <div class="text-2xl font-bold text-slate-900"><?= $totalWrong ?? 0 ?></div>
            <div class="text-sm text-slate-600 mt-1">待复习错题</div>
        </div>
        
        <div class="bg-white rounded-xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                    <i data-lucide="check-circle" class="w-6 h-6 text-green-600"></i>
                </div>
            </div>
            <div class="text-2xl font-bold text-slate-900"><?= $masteredCount ?? 0 ?></div>
            <div class="text-sm text-slate-600 mt-1">已掌握</div>
        </div>
        
        <div class="bg-white rounded-xl p-5 shadow-sm md:col-span-2 flex items-center justify-between">
            <div>
                <div class="text-sm text-slate-600 mb-2">快速练习</div>
                <div class="text-xs text-slate-500">随机抽取 10 道错题进行强化训练</div>
            </div>
            <button onclick="practiceWrong()" 
                    class="bg-amber-600 hover:bg-amber-700 text-white px-6 py-2.5 rounded-lg font-semibold hover:shadow-lg transition-all cursor-pointer">
                <i data-lucide="play" class="w-5 h-5 inline mr-1"></i>
                开始练习
            </button>
        </div>
    </div>
    
    <?php if (empty($questions)): ?>
    <!-- 无错题提示 -->
    <div class="bg-white rounded-2xl p-12 text-center shadow-sm">
        <i data-lucide="check-circle" class="w-16 h-16 text-green-600 mx-auto mb-4"></i>
        <h2 class="text-2xl font-bold text-slate-900 mb-2">太棒了！</h2>
        <p class="text-slate-600 mb-6">你目前没有任何错题，继续保持优秀的学习状态！</p>
        <a href="/practice" class="inline-flex items-center text-blue-600 hover:text-blue-700 font-medium cursor-pointer">
            <i data-lucide="book-open" class="w-5 h-5 mr-2"></i>
            去章节练习
        </a>
    </div>
    <?php else: ?>
    <!-- 错题列表 -->
    <div class="space-y-4">
        <?php foreach ($questions as $idx => $q): ?>
        <div class="bg-white rounded-xl p-6 shadow-sm border-l-4 border-amber-500">
            <div class="flex justify-between items-start mb-4">
                <div class="flex items-center space-x-3">
                    <span class="bg-amber-100 text-amber-800 px-3 py-1 rounded-full text-xs font-medium">
                        第 <?= $offset + $idx + 1 ?> 题
                    </span>
                    <span class="text-sm text-slate-500">
                        <?= htmlspecialchars($q['chapter_name']) ?>
                    </span>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="text-xs text-slate-500">
                        <i data-lucide="rotate-cw" class="w-3 h-3 inline mr-1"></i>
                        错误 <?= $q['wrong_count'] ?> 次
                    </span>
                </div>
            </div>
            
            <p class="text-slate-900 font-medium mb-4">
                <?= htmlspecialchars($q['question_text']) ?>
            </p>
            
            <div class="flex justify-between items-center">
                <div class="text-sm text-slate-600">
                    正确答案：<span class="font-semibold text-green-600"><?= htmlspecialchars($q['correct_answer']) ?></span>
                </div>
                <div class="flex items-center space-x-2">
                    <button onclick="reviewQuestion(<?= $q['id'] ?>)" 
                            class="text-blue-600 hover:text-blue-700 text-sm font-medium cursor-pointer">
                        查看题目
                    </button>
                    <button onclick="markAsMastered(<?= $q['id'] ?>)" 
                            class="text-green-600 hover:text-green-700 text-sm font-medium cursor-pointer flex items-center">
                        <i data-lucide="check" class="w-4 h-4 mr-1"></i>
                        已掌握
                    </button>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <!-- 分页 -->
    <?php if ($totalPages > 1): ?>
    <div class="mt-8 flex justify-center space-x-2">
        <?php if ($currentPage > 1): ?>
        <a href="?page=<?= $currentPage - 1 ?>" 
           class="px-4 py-2 bg-white border border-slate-300 rounded-lg text-slate-700 hover:bg-slate-50 transition-all cursor-pointer">
            上一页
        </a>
        <?php endif; ?>
        
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <a href="?page=<?= $i ?>" 
           class="px-4 py-2 <?= $i === $currentPage ? 'bg-blue-600 text-white' : 'bg-white text-slate-700 hover:bg-slate-50' ?> border border-slate-300 rounded-lg transition-all cursor-pointer">
            <?= $i ?>
        </a>
        <?php endfor; ?>
        
        <?php if ($currentPage < $totalPages): ?>
        <a href="?page=<?= $currentPage + 1 ?>" 
           class="px-4 py-2 bg-white border border-slate-300 rounded-lg text-slate-700 hover:bg-slate-50 transition-all cursor-pointer">
            下一页
        </a>
        <?php endif; ?>
    </div>
    <?php endif; ?>
    <?php endif; ?>
</div>

<script>
function practiceWrong() {
    window.location.href = '/profile/wrong-questions/practice';
}

function reviewQuestion(id) {
    window.location.href = '/practice/question/' + id;
}

function markAsMastered(id) {
    if (confirm('确定这道题已经掌握了吗？')) {
        fetch('/profile/wrong-questions/remove', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            },
            body: JSON.stringify({ question_id: id })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                location.reload();
            }
        });
    }
}

document.addEventListener('DOMContentLoaded', function() {
    lucide.createIcons();
});
</script>
