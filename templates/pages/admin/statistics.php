<?php $this->layout('admin', ['title' => $title]) ?>

<?php $this->start('content') ?>
<div class="p-8">
    <h1 class="text-3xl font-bold text-slate-900 mb-6">数据统计</h1>
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- 考试通过率 -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
            <h2 class="text-lg font-semibold mb-4">考试通过率</h2>
            <div class="flex items-center gap-4">
                <div class="text-4xl font-bold <?=$stats['pass_rate'] >= 60 ? 'text-success' : 'text-warning'?>">
                    <?=$stats['pass_rate']?>%
                </div>
                <div class="text-sm text-slate-600">
                    <p>总考试：<?=$stats['total_exams']?> 次</p>
                    <p>通过：<?=$stats['passed_exams']?> 次</p>
                </div>
            </div>
        </div>

        <!-- 热门错题 -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
            <h2 class="text-lg font-semibold mb-4">热门错题 TOP 5</h2>
            <div class="space-y-2">
                <?php if (empty($stats['top_wrong_questions'])): ?>
                <p class="text-slate-500 text-sm">暂无错题数据</p>
                <?php else: ?>
                    <?php foreach (array_slice($stats['top_wrong_questions'], 0, 5) as $q): ?>
                    <div class="flex items-center justify-between p-2 bg-slate-50 rounded">
                        <span class="text-sm text-slate-700 truncate flex-1"><?=$q['question_text']?></span>
                        <span class="text-xs font-medium text-error ml-2">错<?=$q['wrong_count']?>次</span>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $this->stop() ?>
