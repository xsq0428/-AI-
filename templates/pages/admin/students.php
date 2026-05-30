<?php $this->layout('admin', ['title' => $title]) ?>

<?php $this->start('content') ?>
<div class="p-8">
    <h1 class="text-3xl font-bold text-slate-900 mb-6">学员管理</h1>
    
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">姓名</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">邮箱</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">手机</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">最后登录</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">状态</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">注册时间</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                <?php if (empty($students)): ?>
                <tr><td colspan="6" class="px-6 py-8 text-center text-slate-500">暂无学员</td></tr>
                <?php else: ?>
                    <?php foreach ($students as $student): ?>
                    <tr>
                        <td class="px-6 py-4 font-medium text-slate-900"><?=$student['nickname']?></td>
                        <td class="px-6 py-4 text-sm text-slate-500"><?=$student['email']?></td>
                        <td class="px-6 py-4 text-sm text-slate-500"><?=$student['phone'] ?? '-'?></td>
                        <td class="px-6 py-4 text-sm text-slate-500">
                            <?=$student['last_login_at'] ? date('Y-m-d H:i', strtotime($student['last_login_at'])) : '从未'?>
                        </td>
                        <td class="px-6 py-4">
                            <?php if ($student['is_locked']): ?>
                                <span class="text-xs px-2 py-1 rounded bg-red-100 text-red-800">已锁定</span>
                            <?php else: ?>
                                <span class="text-xs px-2 py-1 rounded bg-green-100 text-green-800">正常</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-500"><?=date('Y-m-d', strtotime($student['created_at']))?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <?php if ($pagination['total'] > 1): ?>
    <div class="flex justify-center gap-2 mt-6">
        <?php for ($i = 1; $i <= $pagination['total']; $i++): ?>
            <a href="?page=<?=$i?>" class="px-4 py-2 rounded-lg <?=$i == $pagination['current'] ? 'bg-primary text-white' : 'bg-white text-slate-700 border'?>">
                <?=$i?>
            </a>
        <?php endfor; ?>
    </div>
    <?php endif; ?>
</div>
<?php $this->stop() ?>
