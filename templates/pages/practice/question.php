<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $data['title'] ?? '在线练习' ?> - 科目一在线考试系统</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Open+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <!-- Tailwind 配置 -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        heading: ['Poppins', 'Microsoft YaHei', 'sans-serif'],
                        body: ['Open Sans', 'Microsoft YaHei', 'sans-serif'],
                    },
                    colors: {
                        primary: '#1E40AF',
                        secondary: '#3B82F6',
                        success: '#10B981',
                        error: '#EF4444',
                        warning: '#F59E0B',
                    }
                }
            }
        }
    </script>
    
    <style>
        body {
            font-family: 'Open Sans', 'Microsoft YaHei', sans-serif;
        }
        .option-card {
            transition: all 0.2s ease;
        }
        .option-card:hover {
            border-color: #3B82F6;
            background-color: #EFF6FF;
        }
        .option-card.selected {
            border-color: #1E40AF;
            background-color: #DBEAFE;
        }
    </style>
</head>
<body class="bg-slate-50 min-h-screen">
    <!-- 顶部导航栏 -->
    <div class="bg-gradient-to-r from-blue-800 to-blue-600 text-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <a href="/" class="text-xl font-bold hover:text-blue-100 transition-colors">
                        科目一在线考试
                    </a>
                </div>
                
                <div class="flex items-center space-x-4">
                    <a href="/practice" class="bg-white bg-opacity-10 hover:bg-opacity-20 px-3 py-2 rounded-lg text-sm font-medium transition-all">
                        <i data-lucide="arrow-left" class="w-4 h-4 inline mr-1"></i>
                        返回练习
                    </a>
                    
                    <?php if (isset($_SESSION['user'])): ?>
                        <a href="/profile" class="bg-white bg-opacity-10 hover:bg-opacity-20 px-4 py-2 rounded-lg text-sm font-medium transition-all flex items-center">
                            <i data-lucide="user" class="w-4 h-4 mr-1"></i>
                            我的中心
                        </a>
                        <a href="/logout" class="bg-white bg-opacity-10 hover:bg-opacity-20 px-3 py-2 rounded-lg text-sm font-medium transition-all">
                            退出
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- 主要内容 -->
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- 进度条 -->
        <?php
        $question = $data['question'] ?? null;
        $totalInChapter = $data['totalInChapter'] ?? 0;
        $currentPosition = $data['currentPosition'] ?? 1;
        ?>
        <div class="mb-6">
            <div class="flex justify-between items-center mb-2">
                <span class="text-sm font-medium text-slate-600">
                    第 <?= $currentPosition ?> / <?= $totalInChapter ?> 题
                </span>
                <span class="text-sm text-slate-500">
                    <?= $question['chapter_name'] ?? '章节练习' ?>
                </span>
            </div>
            <div class="w-full bg-slate-200 rounded-full h-2">
                <div class="bg-primary h-2 rounded-full transition-all duration-300" 
                     style="width: <?= $totalInChapter > 0 ? round(($currentPosition / $totalInChapter) * 100) : 0 ?>%"></div>
            </div>
        </div>

        <!-- 题目卡片 -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <!-- 题目类型标签 -->
            <div class="bg-slate-50 px-6 py-3 border-b border-slate-200">
                <div class="flex items-center justify-between">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                        <?= $question['question_type'] === 'judge' ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-800' ?>">
                        <?= $question['question_type'] === 'judge' ? '判断题' : '单选题' ?>
                    </span>
                    <span class="text-sm text-slate-500">
                        本题 <?= $question['score'] ?? 1 ?> 分
                    </span>
                </div>
            </div>

            <!-- 题目内容 -->
            <div class="p-6">
                <h2 class="text-lg font-semibold text-slate-900 mb-6">
                    <span class="text-primary mr-2"><?= $question['question_number'] ?? '' ?>.</span>
                    <?= htmlspecialchars($question['question_text'] ?? '') ?>
                </h2>

                <!-- 选项 -->
                <?php if (!empty($question['options'])): ?>
                    <div class="space-y-3 mb-6">
                        <?php foreach ($question['options'] as $key => $option): ?>
                            <label class="flex items-start p-4 border-2 border-slate-200 rounded-xl cursor-pointer option-card">
                                <input type="radio" name="answer" value="<?= esc_html($key) ?>" 
                                       class="mt-1 w-4 h-4 text-primary border-slate-300 focus:ring-primary">
                                <span class="ml-3 text-slate-700 flex-1">
                                    <span class="font-medium text-slate-900 mr-2"><?= esc_html($key) ?>.</span>
                                    <?= esc_html($option) ?>
                                </span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <!-- 答题按钮 -->
                <form method="POST" action="/practice/answer" id="answerForm" data-csrf="<?= csrf_token() ?>" data-ver="<?= time() ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="question_id" value="<?= $question['id'] ?>">
                    <input type="hidden" name="answer" id="selectedAnswer">
                    
                    <div class="flex items-center justify-between pt-6 border-t border-slate-200">
                        <button type="button" onclick="markAsWrong()" 
                                class="text-slate-500 hover:text-amber-600 text-sm font-medium flex items-center">
                            <i data-lucide="flag" class="w-4 h-4 mr-1"></i>
                            标记为错题
                        </button>
                        
                        <div class="flex space-x-3">
                            <?php if (!$data['isFirstQuestion'] ?? true): ?>
                                <a href="/practice/question/<?= $data['prevQuestionId'] ?? '' ?>" 
                                   class="px-6 py-2 border border-slate-300 rounded-lg text-slate-700 hover:bg-slate-50 font-medium">
                                    上一题
                                </a>
                            <?php endif; ?>
                            
                            <button type="button" onclick="submitAnswer()" 
                                    class="px-6 py-2 bg-primary text-white rounded-lg hover:bg-blue-700 font-medium">
                                提交答案
                            </button>
                            
                            <?php if (isset($data['nextQuestionId'])): ?>
                                <a href="/practice/question/<?= $data['nextQuestionId'] ?>" 
                                   class="px-6 py-2 border border-slate-300 rounded-lg text-slate-700 hover:bg-slate-50 font-medium">
                                    下一题
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- JavaScript -->
    <script defer>
        if (document.readyState === "loading") {
            document.addEventListener("DOMContentLoaded", init);
        } else {
            init();
        }
        
        function init() {
        
        // 调试：检查 CSRF token
        const form = document.getElementById('answerForm');
        console.log('[Debug] Form exists:', !!form);
        console.log('[Debug] dataset:', form ? form.dataset : 'null');
        console.log('[Debug] data-csrf value:', form ? form.dataset.csrf : 'null');
        console.log('[Debug] CSRF length:', form && form.dataset.csrf ? form.dataset.csrf.length : 0);
        
        async function submitAnswer() {
            console.log('[Submit] 开始提交答案...');
            const selected = document.querySelector('input[name="answer"]:checked');
            console.log('[Submit] 选中的答案:', selected ? selected.value : '未选择');
            
            if (!selected) {
                alert('请先选择一个答案');
                return;
            }
            
            const data = {
                question_id: <?= $question['id'] ?>,
                answer: selected.value,
                _token: document.getElementById('answerForm').dataset.csrf
            };
            console.log('[Submit] 提交数据:', data);
            
            try {
                console.log('[Submit] 发送请求...');
                const response = await fetch('/practice/answer', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(data)
                });
                
                console.log('[Submit] 响应状态:', response.status);
                const text = await response.text();
                console.log('[Submit] 响应内容:', text);
                
                const result = JSON.parse(text);
                
                if (result.success) {
                    console.log('[Submit] 提交成功，正确:', result.data.correct);
                    alert(result.correct ? '✅ 回答正确！' : '❌ 回答错误，正确答案是：' + result.data.correct_answer);
                    if (result.data.next_question_id) {
                        window.location.href = '/practice/question/' + result.data.next_question_id;
                    }
                } else {
                    alert('提交失败：' + (result.message || '未知错误'));
                }
            } catch (error) {
                console.error('[Submit] 错误:', error);
                alert('提交失败：' + error.message);
            }
        }
        
        function markAsWrong() {
            fetch('/practice/mark-wrong', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    question_id: <?= $question['id'] ?>,
                    _token: document.getElementById('answerForm').dataset.csrf
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('已加入错题本');
                } else {
                    alert('操作失败');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('操作失败');
            });
        }
        
        // 键盘快捷键
        document.addEventListener('keydown', function(e) {
            if (e.key >= '1' && e.key <= '4') {
                const options = document.querySelectorAll('input[name="answer"]');
                if (options[e.key - 1]) {
                    options[e.key - 1].checked = true;
                }
            }
            if (e.key === 'Enter') {
                submitAnswer();
            }
        });
    </script>
</body>
</html>
