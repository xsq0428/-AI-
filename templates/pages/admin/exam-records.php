<?php $this->layout('admin', ['title' => $title]) ?>

<?php $this->start('content') ?>
<div class="p-8">
    <h1 class="text-3xl font-bold text-slate-900 mb-6">考试记录</h1>
    
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">学员</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">得分</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">结果</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">完成时间</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">耗时</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                <?php if (empty($records)): ?>
                <tr><td colspan="5" class="px-6 py-8 text-center text-slate-500">暂无考试记录</td></tr>
                <?php else: ?>
                    <?php foreach ($records as $record): ?>
                    <tr>
                        <td class="px-6 py-4">
                            <div>
                                <p class="font-medium text-slate-900"><?=$record['user_name'] ?: '已删除'?></p>
                                <p class="text-xs text-slate-500"><?=$record['email'] ?? ''?></p>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-lg font-bold <?=$record['score'] >= 90 ? 'text-success' : 'text-error'?>">
                                <?=$record['score']?>
                            </span>
                            <span class="text-slate-500 text-sm">/ 100</span>
                        </td>
                        <td class="px-6 py-4">
                            <?php if ($record['score'] >= 90): ?>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    ✓ 通过
                                </span>
                            <?php else: ?>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    ✗ 未通过
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-500">
                            <?=date('Y-m-d H:i', strtotime($record['finished_at']))?>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-500">
                            <?=floor($record['duration'] / 60)?>分<?=ceil($record['duration'] % 60)?>秒
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $this->stop() ?>
