<!-- 题目卡片 -->
<div class="max-w-3xl mx-auto px-4 py-8">
    <div class="bg-white rounded-2xl shadow-sm border-l-4 
        <?php if (isset($questionStatus)): ?>
            <?= $questionStatus === 'correct' ? 'border-green-500 bg-green-50' : '' ?>
            <?= $questionStatus === 'wrong' ? 'border-red-500 bg-red-50' : '' ?>
        <?php else: ?>
            border-blue-600
        <?php endif; ?>
        overflow-hidden">
        
        <!-- 题目标题 -->
        <div class="p-6">
            <!-- 题目类型和知识点 -->
            <div class="flex items-start justify-between mb-4">
                <div class="flex items-center space-x-3">
                    <span class="text-xs font-medium 
                        <?= $question['question_type'] === 'single_choice' ? 'text-blue-600 bg-blue-100' : 'text-purple-600 bg-purple-100' ?> 
                        px-3 py-1 rounded-full">
                        <?= $question['question_type'] === 'single_choice' ? '单选题' : '判断题' ?>
                    </span>
                    <span class="text-xs text-slate-500">
                        <?= isset($knowledgePoint) ? htmlspecialchars($knowledgePoint) : '' ?>
                    </span>
                </div>
                <div class="flex items-center space-x-2">
                    <button onclick="toggleFavorite()" class="p-2 text-slate-400 hover:text-amber-500 transition-colors cursor-pointer" aria-label="收藏本题">
                        <i data-lucide="heart" class="w-5 h-5"></i>
                    </button>
                    <button onclick="reportQuestion()" class="p-2 text-slate-400 hover:text-blue-600 transition-colors cursor-pointer" aria-label="题目反馈">
                        <i data-lucide="flag" class="w-5 h-5"></i>
                    </button>
                </div>
            </div>
            
            <!-- 题干 -->
            <h2 class="text-xl font-semibold text-slate-900 mb-6">
                <?= htmlspecialchars($question['question_text']) ?>
            </h2>
            
            <!-- 题目图片（如果有） -->
            <?php if (!empty($question['image_url'])): ?>
            <div class="mb-6">
                <img src="<?= htmlspecialchars($question['image_url']) ?>" alt="题目图片" class="max-w-full h-auto rounded-lg border border-slate-200">
            </div>
            <?php endif; ?>
            
            <!-- 选项列表 -->
            <div class="space-y-3" id="options-container">
                <?php
                $options = ['A', 'B', 'C', 'D'];
                $optionKeys = ['option_a', 'option_b', 'option_c', 'option_d'];
                
                foreach ($optionKeys as $index => $key):
                    if (empty($question[$key])) continue;
                ?>
                <button 
                    onclick="selectOption('<?= $options[$index] ?>')"
                    class="option-card w-full text-left px-6 py-4 border-2 rounded-xl bg-white 
                    <?= (isset($selectedAnswer) && $selectedAnswer === $options[$index]) ? 
                        ($isCorrect ? 'border-green-500 bg-green-50' : 'border-red-500 bg-red-50') : 
                        'border-slate-200 hover:border-blue-300' ?> 
                    transition-all cursor-pointer"
                    <?= isset($answered) && $answered ? 'disabled' : '' ?>
                >
                    <div class="flex items-center">
                        <span class="w-8 h-8 rounded-full 
                            <?= (isset($selectedAnswer) && $selectedAnswer === $options[$index]) ? 
                                ($isCorrect ? 'bg-green-500 text-white' : 'bg-red-500 text-white') : 
                                'bg-slate-200 text-slate-600' ?> 
                            flex items-center justify-center font-bold mr-4">
                            <?= isset($selectedAnswer) && $selectedAnswer === $options[$index] ? '✓' : $options[$index] ?>
                        </span>
                        <span class="font-medium 
                            <?= (isset($selectedAnswer) && $selectedAnswer === $options[$index]) ? 
                                ($isCorrect ? 'text-green-700' : 'text-red-700') : 
                                'text-slate-700' ?>
                        ">
                            <?= htmlspecialchars($options[$index]) ?>. <?= htmlspecialchars($question[$key]) ?>
                        </span>
                    </div>
                </button>
                <?php endforeach; ?>
            </div>
        </div>
        
        <!-- 答案和解析（答题后显示） -->
        <?php if (isset($answered) && $answered): ?>
        <div class="bg-blue-50 border-t border-blue-100 p-6">
            <!-- 答题结果 -->
            <div class="flex items-center mb-4">
                <?php if ($isCorrect): ?>
                <i data-lucide="circle-check" class="w-6 h-6 text-green-600 mr-2"></i>
                <span class="font-semibold text-green-600">回答正确！</span>
                <?php else: ?>
                <i data-lucide="circle-x" class="w-6 h-6 text-red-600 mr-2"></i>
                <span class="font-semibold text-red-600">回答错误</span>
                <?php endif; ?>
            </div>
            
            <!-- 正确答案 -->
            <div class="mb-4">
                <p class="font-medium text-slate-900 mb-2">
                    正确答案：<span class="text-blue-600 font-bold"><?= htmlspecialchars($question['correct_answer']) ?></span>
                </p>
            </div>
            
            <!-- 答案解析 -->
            <?php if (!empty($question['explanation'])): ?>
            <div class="mb-4">
                <h3 class="font-semibold text-slate-900 mb-2">答案解析：</h3>
                <p class="text-slate-700 leading-relaxed">
                    <?= nl2br(htmlspecialchars($question['explanation'])) ?>
                </p>
            </div>
            <?php endif; ?>
            
            <!-- 相关法规 -->
            <?php if (!empty($question['regulation'])): ?>
            <div class="flex items-start p-4 bg-white rounded-lg">
                <i data-lucide="book-open" class="w-5 h-5 text-blue-600 mr-2 mt-0.5"></i>
                <div>
                    <span class="text-sm font-medium text-slate-900">相关法规：</span>
                    <span class="text-sm text-slate-600"><?= htmlspecialchars($question['regulation']) ?></span>
                </div>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>
        
        <!-- 导航按钮 -->
        <div class="bg-slate-50 border-t border-slate-200 p-4 flex justify-between">
            <button 
                onclick="prevQuestion()" 
                class="px-6 py-3 border border-slate-300 rounded-lg text-slate-700 font-medium hover:bg-slate-100 transition-colors cursor-pointer"
                <?= isset($isFirstQuestion) && $isFirstQuestion ? 'disabled' : '' ?>
            >
                ← 上一题
            </button>
            <button 
                onclick="nextQuestion()" 
                class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium hover:shadow-lg transition-all cursor-pointer"
            >
                下一题 →
            </button>
        </div>
    </div>
    
    <!-- 标记本题 -->
    <div class="mt-6 flex justify-between items-center">
        <button onclick="toggleMark()" class="text-sm text-slate-600 hover:text-blue-600 transition-colors cursor-pointer flex items-center">
            <i data-lucide="bookmark" class="w-5 h-5 mr-1"></i>
            <span id="mark-text">标记本题</span>
        </button>
        <div class="flex items-center space-x-2 text-sm text-slate-500">
            <input type="checkbox" id="mark-checkbox" onchange="toggleMark()" class="w-4 h-4 text-blue-600 rounded">
            <label for="mark-checkbox">需要复习</label>
        </div>
    </div>
</div>

<script>
let selectedAnswer = null;
let isMarked = false;

function selectOption(option) {
    if (selectedAnswer) return; // 已经答题不能再选
    
    selectedAnswer = option;
    
    // 提交答案
    fetch('/practice/answer', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
        },
        body: JSON.stringify({
            question_id: <?= $question['id'] ?>,
            answer: option
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            // 更新 UI 显示答案
            location.reload();
        } else {
            alert('提交失败，请重试');
        }
    });
}

function nextQuestion() {
    window.location.href = '/practice/next-question';
}

function prevQuestion() {
    window.location.href = '/practice/prev-question';
}

function toggleMark() {
    isMarked = !isMarked;
    document.getElementById('mark-checkbox').checked = isMarked;
    document.getElementById('mark-text').textContent = isMarked ? '已标记' : '标记本题';
}

function toggleFavorite() {
    // 调用父级的收藏函数
    if (typeof parent.toggleFavorites === 'function') {
        parent.toggleFavorites();
    }
}

function reportQuestion() {
    const reason = prompt('请说明题目存在的问题：');
    if (reason) {
        alert('感谢您的反馈，我们会尽快审核！');
    }
}

// 自动聚焦
document.addEventListener('DOMContentLoaded', function() {
    if (!selectedAnswer) {
        document.querySelector('.option-card')?.focus();
    }
});
</script>
