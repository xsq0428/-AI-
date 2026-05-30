<?php $this->layout('admin', ['title' => $title]) ?>

<?php $this->start('content') ?>
<div class="p-8">
    <!-- 页面头部 -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-900">管理后台</h1>
        <p class="text-slate-600 mt-2">欢迎回来，<?=$_SESSION['user']['nickname'] ?? '管理员'?></p>
    </div>

    <!-- 统计卡片 -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-600">学员总数</p>
                    <p class="text-3xl font-bold text-primary mt-1"><?=$stats['total_students']?></p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i data-lucide="users" class="w-6 h-6 text-primary"></i>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-600">题目总数</p>
                    <p class="text-3xl font-bold text-success mt-1"><?=$stats['total_questions']?></p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <i data-lucide="book-open" class="w-6 h-6 text-success"></i>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-600">考试记录</p>
                    <p class="text-3xl font-bold text-warning mt-1"><?=$stats['total_exams']?></p>
                </div>
                <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                    <i data-lucide="clipboard-list" class="w-6 h-6 text-warning"></i>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-600">今日新增</p>
                    <p class="text-3xl font-bold text-purple-600 mt-1"><?=$stats['today_new_users']?></p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i data-lucide="user-plus" class="w-6 h-6 text-purple-600"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- 章节分布和活跃用户 -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- 章节分布 -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
            <h2 class="text-lg font-semibold text-slate-900 mb-4">章节分布</h2>
            <div class="space-y-3">
                <?php foreach ($stats['chapters'] as $chapter): ?>
                <div class="flex items-center justify-between p-3 bg-slate-50 rounded-lg">
                    <span class="text-slate-700"><?=$chapter['name']?></span>
                    <span class="text-sm font-medium text-primary"><?=$chapter['question_count']?> 题</span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- 最近活跃用户 -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
            <h2 class="text-lg font-semibold text-slate-900 mb-4">最近活跃用户</h2>
            <div class="space-y-3">
                <?php if (empty($stats['recent_active_users'])): ?>
                <p class="text-slate-500 text-sm">暂无活跃用户</p>
                <?php else: ?>
                    <?php foreach ($stats['recent_active_users'] as $user): ?>
                    <div class="flex items-center justify-between p-3 bg-slate-50 rounded-lg">
                        <div>
                            <p class="text-slate-900 font-medium"><?=$user['nickname']?></p>
                            <p class="text-xs text-slate-500"><?=$user['email']?></p>
                        </div>
                        <span class="text-xs text-slate-500"><?=date('m-d H:i', strtotime($user['last_login_at']))?></span>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- 快捷操作 -->
    <div class="mt-8">
        <h2 class="text-lg font-semibold text-slate-900 mb-4">快捷操作</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="/admin/questions" class="flex items-center gap-3 p-4 bg-white rounded-xl shadow-sm border border-slate-200 hover:shadow-md transition-shadow">
                <i data-lucide="book-plus" class="w-6 h-6 text-primary"></i>
                <span class="font-medium text-slate-900">管理题库</span>
            </a>
            <a href="/admin/students" class="flex items-center gap-3 p-4 bg-white rounded-xl shadow-sm border border-slate-200 hover:shadow-md transition-shadow">
                <i data-lucide="users" class="w-6 h-6 text-success"></i>
                <span class="font-medium text-slate-900">学员管理</span>
            </a>
            <a href="/admin/exam-records" class="flex items-center gap-3 p-4 bg-white rounded-xl shadow-sm border border-slate-200 hover:shadow-md transition-shadow">
                <i data-lucide="clipboard-check" class="w-6 h-6 text-warning"></i>
                <span class="font-medium text-slate-900">考试记录</span>
            </a>
        </div>
    </div>
</div>

<script>
    lucide.createIcons();
</script>
<?php $this->stop() ?>
