<?php $this->layout('admin', ['title' => $title]) ?>

<?php $this->start('content') ?>
<div class="p-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold text-slate-900">题库管理</h1>
        <a href="/admin/questions/create" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-blue-700 flex items-center gap-2">
            <i data-lucide="plus" class="w-5 h-5"></i>
            <span>添加题目</span>
        </a>
    </div>

    <!-- 筛选器 -->
    <form class="flex gap-4 mb-6" method="GET">
        <select name="chapter" class="px-4 py-2 border border-slate-300 rounded-lg">
            <option value="">全部章节</option>
            <?php foreach ($chapters as $chapter): ?>
                <option value="<?=$chapter['id']?>" <?=$filters['chapter'] == $chapter['id'] ? 'selected' : ''?>>
                    <?=$chapter['name']?>
                </option>
            <?php endforeach; ?>
        </select>
        <input type="text" name="search" placeholder="搜索题目..." value="<?=$filters['search']?>" class="flex-1 px-4 py-2 border border-slate-300 rounded-lg">
        <button type="submit" class="px-6 py-2 bg-primary text-white rounded-lg hover:bg-blue-700">搜索</button>
    </form>

    <!-- 题目列表 -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">题目</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">章节</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">类型</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">答案</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">难度</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">操作</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                <?php if (empty($questions)): ?>
                <tr><td colspan="6" class="px-6 py-8 text-center text-slate-500">暂无题目</td></tr>
                <?php else: ?>
                    <?php foreach ($questions as $q): ?>
                    <tr>
                        <td class="px-6 py-4 max-w-md">
                            <p class="text-sm text-slate-900 truncate"><?=$q['question_text']?></p>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-500"><?=$q['chapter_name'] ?? '未分类'?></td>
                        <td class="px-6 py-4">
                            <span class="text-xs px-2 py-1 rounded <?=$q['question_type'] === 'single_choice' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800'?>">
                                <?=$q['question_type'] === 'single_choice' ? '单选题' : '判断题'?>
                            </span>
                        </td>
                        <td class="px-6 py-4 font-medium"><?=$q['correct_answer']?></td>
                        <td class="px-6 py-4">
                            <?php if ($q['difficulty'] === 'easy'): ?>
                                <span class="text-xs text-green-600">简单</span>
                            <?php elseif ($q['difficulty'] === 'medium'): ?>
                                <span class="text-xs text-yellow-600">中等</span>
                            <?php else: ?>
                                <span class="text-xs text-red-600">困难</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4">
                            <a href="/admin/questions/<?=$q['id']?>/edit" class="text-primary hover:text-blue-700 text-sm">编辑</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $this->stop() ?>
