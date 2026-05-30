<!-- 练习/考试通用头部 -->
<div id="exam-header" class="fixed top-0 left-0 right-0 bg-white shadow-md z-50">
    <div class="max-w-5xl mx-auto px-4 py-4">
        <!-- 进度信息 -->
        <div class="flex justify-between items-center mb-3">
            <div class="flex items-center space-x-4">
                <span class="text-sm font-medium text-slate-900">
                    第 <?= $currentPosition ?> 题 / 共 <?= $totalQuestions ?> 题
                </span>
                <?php if ($isExamMode ?? false): ?>
                <div class="flex items-center text-sm <?= $remainingTime < 300 ? 'text-red-600' : 'text-slate-600' ?>">
                    <i data-lucide="timer" class="w-4 h-4 mr-1"></i>
                    <span id="timer">00:00:00</span>
                </div>
                <?php endif; ?>
            </div>
            <div class="flex items-center space-x-4 text-sm">
                <?php if (!$isExamMode ?? true): ?>
                <button onclick="toggleFavorites()" class="text-slate-600 hover:text-amber-500 transition-colors cursor-pointer">
                    <i data-lucide="heart" class="w-5 h-5"></i>
                </button>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- 进度条 -->
        <div class="w-full h-2 bg-slate-200 rounded-full overflow-hidden">
            <div id="progress-bar" 
                 class="h-full bg-gradient-to-r from-blue-500 to-blue-600 rounded-full transition-all duration-300"
                 style="width: <?= ($currentPosition / $totalQuestions) * 100 ?>%"></div>
        </div>
    </div>
</div>

<!-- 底部导航栏（移动端） -->
<div id="mobile-nav" class="md:hidden fixed bottom-0 left-0 right-0 bg-white border-t border-slate-200 z-50">
    <div class="flex justify-around items-center py-2">
        <?php if ($isExamMode ?? false): ?>
        <button onclick="submitExam()" class="flex flex-col items-center p-2 text-red-600 cursor-pointer">
            <i data-lucide="check" class="w-6 h-6"></i>
            <span class="text-xs mt-1">交卷</span>
        </button>
        <?php else: ?>
        <a href="/practice" class="flex flex-col items-center p-2 text-slate-600 cursor-pointer">
            <i data-lucide="home" class="w-6 h-6"></i>
            <span class="text-xs mt-1">首页</span>
        </a>
        <a href="/practice/chapters" class="flex flex-col items-center p-2 text-slate-600 cursor-pointer">
            <i data-lucide="list" class="w-6 h-6"></i>
            <span class="text-xs mt-1">章节</span>
        </a>
        <?php endif; ?>
    </div>
</div>

<script>
<?php if ($isExamMode ?? false): ?>
// 考试倒计时
let remainingTime = <?= $remainingTime ?>;
let timerInterval;

function updateTimer() {
    const hours = Math.floor(remainingTime / 3600);
    const minutes = Math.floor((remainingTime % 3600) / 60);
    const secs = remainingTime % 60;
    
    const timeString = [
        hours.toString().padStart(2, '0'),
        minutes.toString().padStart(2, '0'),
        secs.toString().padStart(2, '0')
    ].join(':');
    
    document.getElementById('timer').textContent = timeString;
    
    // 最后 5 分钟每分钟提醒
    if (remainingTime <= 300 && remainingTime % 60 === 0 && remainingTime > 0) {
        if (confirm('考试时间不足 5 分钟，请尽快完成！')) {
            // 用户确认后继续
        }
    }
    
    // 时间到自动交卷
    if (remainingTime <= 0) {
        clearInterval(timerInterval);
        submitExam();
    }
    
    remainingTime--;
}

timerInterval = setInterval(updateTimer, 1000);
updateTimer(); // 立即执行一次

function submitExam() {
    if (confirm('确定要提交考试吗？提交后将无法修改答案。')) {
        fetch('/exam/submit', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                window.location.href = '/exam/result/' + data.exam_id;
            } else {
                alert('提交失败，请重试');
            }
        });
    }
}
<?php endif; ?>

function toggleFavorites() {
    const questionId = <?= $question['id'] ?>;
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
</script>
