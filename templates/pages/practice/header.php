<!-- 练习页面头部 -->
<div class="bg-white border-b border-slate-200">
    <div class="max-w-5xl mx-auto px-4 py-4">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 mb-1">
                    <?= isset($chapter) ? htmlspecialchars($chapter['name']) : '顺序练习' ?>
                </h1>
                <p class="text-sm text-slate-500">
                    <?php if (isset($currentQuestion) && isset($totalQuestions)): ?>
                    第 <?= $currentQuestion ?> / <?= $totalQuestions ?> 题
                    <?php else: ?>
                    共 <?= isset($totalQuestions) ? $totalQuestions : 0 ?> 道题
                    <?php endif; ?>
                </p>
            </div>
            <div class="flex items-center space-x-4">
                <a href="/practice/chapters" class="text-slate-600 hover:text-blue-600 font-medium transition-colors cursor-pointer">
                    <i data-lucide="list" class="w-5 h-5 inline mr-1"></i>
                    章节列表
                </a>
                <div class="text-sm text-slate-600 flex items-center">
                    <i data-lucide="timer" class="w-4 h-4 mr-1"></i>
                    <span id="timer">00:00:00</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 练习进度条 -->
<div class="bg-slate-200 h-2">
    <div 
        id="progress-bar" 
        class="h-full bg-gradient-to-r from-blue-500 to-blue-600 transition-all duration-300"
        style="width: <?= isset($progress) ? $progress : 0 ?>%"
    ></div>
</div>

<!-- 统计信息 -->
<div class="bg-white border-b border-slate-200">
    <div class="max-w-5xl mx-auto px-4 py-3">
        <div class="flex items-center justify-between text-sm">
            <div class="flex items-center space-x-6">
                <div class="flex items-center">
                    <span class="w-3 h-3 rounded-full bg-green-500 mr-2"></span>
                    <span class="text-slate-600">正确：<strong class="text-green-600" id="correct-count">0</strong></span>
                </div>
                <div class="flex items-center">
                    <span class="w-3 h-3 rounded-full bg-red-500 mr-2"></span>
                    <span class="text-slate-600">错误：<strong class="text-red-600" id="wrong-count">0</strong></span>
                </div>
            </div>
            <button onclick="toggleFavorites()" class="text-slate-600 hover:text-amber-500 transition-colors cursor-pointer">
                <i data-lucide="heart" class="w-5 h-5"></i>
            </button>
        </div>
    </div>
</div>

<script>
// 计时器
let seconds = 0;
let timerInterval;

function startTimer() {
    timerInterval = setInterval(() => {
        seconds++;
        const hours = Math.floor(seconds / 3600);
        const minutes = Math.floor((seconds % 3600) / 60);
        const secs = seconds % 60;
        
        const timeString = [
            hours.toString().padStart(2, '0'),
            minutes.toString().padStart(2, '0'),
            secs.toString().padStart(2, '0')
        ].join(':');
        
        document.getElementById('timer').textContent = timeString;
    }, 1000);
}

// 启动计时器
startTimer();

// 更新统计
function updateStats(correct, wrong) {
    document.getElementById('correct-count').textContent = correct;
    document.getElementById('wrong-count').textContent = wrong;
}

// 收藏题目
function toggleFavorites() {
    const questionId = <?= isset($questionId) ? $questionId : 0 ?>;
    if (questionId > 0) {
        fetch('/profile/favorites/toggle', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            },
            body: JSON.stringify({ question_id: questionId })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
            }
        });
    }
}
</script>
