<!-- 收藏夹页面 -->
<div class="max-w-5xl mx-auto px-4 py-8">
    <!-- 页面标题 -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-900 mb-2">收藏夹</h1>
        <p class="text-slate-600">
            重点难点题目，方便随时复习
        </p>
    </div>
    
    <!-- 统计信息 -->
    <div class="bg-white rounded-xl p-5 shadow-sm mb-8">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i data-lucide="heart" class="w-6 h-6 text-purple-600"></i>
                </div>
                <div>
                    <div class="text-2xl font-bold text-slate-900"><?= $totalCount ?? 0 ?></div>
                    <div class="text-sm text-slate-600">收藏题目</div>
                </div>
            </div>
            <p class="text-sm text-slate-500">
                <i data-lucide="info" class="w-4 h-4 inline mr-1"></i>
                收藏的题目会自动同步，方便多设备查看
            </p>
        </div>
    </div>
    
    <?php if (empty($questions)): ?>
    <!-- 无收藏提示 -->
    <div class="bg-white rounded-2xl p-12 text-center shadow-sm">
        <i data-lucide="heart" class="w-16 h-16 text-slate-300 mx-auto mb-4"></i>
        <h2 class="text-2xl font-bold text-slate-900 mb-2">暂无收藏</h2>
        <p class="text-slate-600 mb-6">你还没有收藏任何题目，在练习或考试中点击❤️收藏重点题目</p>
        <a href="/practice" class="inline-flex items-center text-blue-600 hover:text-blue-700 font-medium cursor-pointer">
            <i data-lucide="book-open" class="w-5 h-5 mr-2"></i>
            去章节练习
        </a>
    </div>
    <?php else: ?>
    <!-- 收藏列表 -->
    <div class="space-y-4">
        <?php foreach ($questions as $idx => $q): ?>
        <div class="bg-white rounded-xl p-6 shadow-sm border-l-4 border-purple-500">
            <div class="flex justify-between items-start mb-4">
                <div class="flex items-center space-x-3">
                    <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-xs font-medium">
                        收藏 #<?= $offset + $idx + 1 ?>
                    </span>
                    <span class="text-sm text-slate-500">
                        <?= htmlspecialchars($q['chapter_name']) ?>
                    </span>
                    <span class="text-xs text-slate-400">
                        <?= date('Y-m-d', strtotime($q['created_at'])) ?>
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
                    <button onclick="removeFavorite(<?= $q['id'] ?>)" 
                            class="text-red-600 hover:text-red-700 text-sm font-medium cursor-pointer flex items-center">
                        <i data-lucide="trash-2" class="w-4 h-4 mr-1"></i>
                        取消收藏
                    </button>
                </div>
            </div>
            
            <?php if (!empty($q['note'])): ?>
            <div class="mt-4 p-3 bg-slate-50 rounded-lg">
                <div class="text-xs text-slate-500 mb-1">备注</div>
                <p class="text-sm text-slate-700"><?= htmlspecialchars($q['note']) ?></p>
            </div>
            <?php endif; ?>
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
           class="px-4 py-2 <?= $i === $currentPage ? 'bg-purple-600 text-white' : 'bg-white text-slate-700 hover:bg-slate-50' ?> border border-slate-300 rounded-lg transition-all cursor-pointer">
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
function reviewQuestion(id) {
    window.location.href = '/practice/question/' + id;
}

function removeFavorite(id) {
    if (confirm('确定要取消收藏吗？')) {
        fetch('/profile/favorites/remove', {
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
