

<!-- 侧边栏遮罩层 -->
<div id="sidebar-overlay" class="hidden fixed inset-0 bg-black bg-opacity-50 z-40 transition-opacity"></div>

<!-- 侧边栏菜单 -->
<aside id="sidebar-menu" class="hidden fixed top-0 left-0 h-full w-72 bg-white shadow-2xl z-50 transform -translate-x-full transition-transform">
    <!-- 侧边栏头部 -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-500 text-white p-6">
        <div class="flex items-center space-x-3 mb-4">
            <div class="w-12 h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center">
                <i data-lucide="book-open" class="w-7 h-7"></i>
            </div>
            <div>
                <h2 class="text-xl font-bold">学习功能</h2>
                <p class="text-sm text-blue-100">科目一在线考试</p>
            </div>
        </div>
        <button id="sidebar-close" class="absolute top-4 right-4 p-2 hover:bg-white hover:bg-opacity-20 rounded-lg transition-all">
            <i data-lucide="x" class="w-6 h-6"></i>
        </button>
    </div>
    
    <!-- 学习功能列表 -->
    <div class="p-4 space-y-2">
        <a href="/practice" class="flex items-center p-3 rounded-xl hover:bg-blue-50 transition-all group">
            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3 group-hover:bg-blue-200">
                <i data-lucide="book-open" class="w-5 h-5 text-blue-600"></i>
            </div>
            <div>
                <div class="font-medium text-slate-900">章节练习</div>
                <div class="text-xs text-slate-500">按章节系统学习</div>
            </div>
        </a>
        
        <a href="/exam" class="flex items-center p-3 rounded-xl hover:bg-blue-50 transition-all group">
            <div class="w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center mr-3 group-hover:bg-amber-200">
                <i data-lucide="clipboard-list" class="w-5 h-5 text-amber-600"></i>
            </div>
            <div>
                <div class="font-medium text-slate-900">模拟考试</div>
                <div class="text-xs text-slate-500">全真模拟测试</div>
            </div>
        </a>
        
        <a href="/user/wrong-questions" class="flex items-center p-3 rounded-xl hover:bg-blue-50 transition-all group">
            <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center mr-3 group-hover:bg-red-200">
                <i data-lucide="circle-x" class="w-5 h-5 text-red-600"></i>
            </div>
            <div>
                <div class="font-medium text-slate-900">错题集</div>
                <div class="text-xs text-slate-500">查漏补缺</div>
            </div>
        </a>
    </div>
    
    <!-- 用户信息 -->
    <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-slate-200 bg-slate-50">
        <?php if (isset($_SESSION["user_id"])): ?>
        <a href="/profile" class="flex items-center p-3 rounded-xl hover:bg-white transition-all">
            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                <i data-lucide="user" class="w-5 h-5 text-blue-600"></i>
            </div>
            <div>
                <div class="font-medium text-slate-900">个人中心</div>
                <div class="text-xs text-slate-500">查看学习进度</div>
            </div>
        </a>
        <a href="/logout" class="flex items-center p-3 mt-2 rounded-xl hover:bg-red-50 transition-all text-red-600">
            <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center mr-3">
                <i data-lucide="log-out" class="w-5 h-5 text-red-600"></i>
            </div>
            <div>
                <div class="font-medium">退出登录</div>
            </div>
        </a>
        <?php else: ?>
        <a href="/login" class="flex items-center justify-center p-3 mb-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl transition-all font-medium">
            <i data-lucide="log-in" class="w-5 h-5 mr-2"></i>
            登录账号
        </a>
        <a href="/register" class="flex items-center justify-center p-3 border-2 border-slate-300 hover:bg-slate-50 text-slate-700 rounded-xl transition-all font-medium">
            <i data-lucide="user-plus" class="w-5 h-5 mr-2"></i>
            免费注册
        </a>
        <?php endif; ?>
    </div>
</aside>

<!-- 侧边栏控制脚本 -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const sidebarToggle = document.getElementById('sidebar-toggle');
    const sidebarClose = document.getElementById('sidebar-close');
    const sidebarMenu = document.getElementById('sidebar-menu');
    const sidebarOverlay = document.getElementById('sidebar-overlay');
    
    // 打开侧边栏
    sidebarToggle.addEventListener('click', function() {
        sidebarMenu.classList.remove('hidden');
        sidebarOverlay.classList.remove('hidden');
        setTimeout(() => {
            sidebarMenu.classList.remove('-translate-x-full');
        }, 10);
    });
    
    // 关闭侧边栏
    function closeSidebar() {
        sidebarMenu.classList.add('-translate-x-full');
        setTimeout(() => {
            sidebarMenu.classList.add('hidden');
            sidebarOverlay.classList.add('hidden');
        }, 300);
    }
    
    sidebarClose.addEventListener('click', closeSidebar);
    sidebarOverlay.addEventListener('click', closeSidebar);
    
    // ESC 键关闭
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeSidebar();
        }
    });
});
</script>
<!-- 章节选择页面 -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 pt-8">
    <!-- 页面标题 -->
    <div class="mb-8 flex items-center">
        <!-- 汉堡按钮 -->
        <button id="sidebar-toggle" class="mr-4 p-2 hover:bg-slate-100 rounded-lg transition-all">
            <i data-lucide="menu" class="w-7 h-7 text-slate-700"></i>
        </button>
        
        <div>
            <h1 class="text-3xl font-bold text-slate-900 mb-2">章节练习</h1>
            <p class="text-slate-600">
                选择章节开始系统学习，夯实基础知识
            </p>
        </div>
    </div>
    
    <!-- 章节列表 -->
    <div class="grid md:grid-cols-2 gap-6">
        <?php foreach ($chapters as $chapter): ?>
        <a href="/practice/chapter/<?= $chapter['id'] ?>" class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-xl transition-shadow cursor-pointer block no-underline">
            <div class="flex items-start justify-between mb-4">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center
                        <?= isset($chapter['completed']) && $chapter['completed'] ? 'bg-green-100' : 'bg-blue-100' ?>
                    ">
                        <?php if (isset($chapter['completed']) && $chapter['completed']): ?>
                            <i data-lucide="check-circle" class="w-7 h-7 text-green-600"></i>
                        <?php else: ?>
                            <i data-lucide="book-open" class="w-7 h-7 text-blue-600"></i>
                        <?php endif; ?>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-slate-900">
                            <?= htmlspecialchars($chapter['name']) ?>
                        </h3>
                        <p class="text-sm text-slate-500 mt-1">
                            <?= isset($chapter['total_questions']) ? $chapter['total_questions'] : 0 ?> 道题
                        </p>
                    </div>
                </div>
                <div class="text-right">
                    <?php if (isset($chapter['progress']) && $chapter['progress'] > 0): ?>
                    <div class="text-2xl font-bold text-blue-600">
                        <?= $chapter['progress'] ?>%
                    </div>
                    <div class="text-xs text-slate-500 mt-1">
                        <?= isset($chapter['completed_count']) ? $chapter['completed_count'] : 0 ?>/<?= isset($chapter['total_questions']) ? $chapter['total_questions'] : 0 ?>
                    </div>
                    <?php else: ?>
                    <div class="text-sm text-slate-400">未开始</div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- 进度条 -->
            <?php if (isset($chapter['progress']) && $chapter['progress'] > 0): ?>
            <div class="w-full h-2 bg-slate-200 rounded-full overflow-hidden">
                <div class="h-full bg-gradient-to-r from-blue-500 to-blue-600 rounded-full" 
                     style="width: <?= $chapter['progress'] ?>%"></div>
            </div>
            <?php else: ?>
            <div class="w-full h-2 bg-slate-100 rounded-full"></div>
            <?php endif; ?>
            
            <!-- 章节描述 -->
            <?php if (!empty($chapter['description'])): ?>
            <p class="text-sm text-slate-600 mt-4 line-clamp-2">
                <?= htmlspecialchars($chapter['description']) ?>
            </p>
            <?php endif; ?>
        </a>
        <?php endforeach; ?>
    </div>
    
    <!-- 学习建议 -->
    <div class="mt-8 bg-blue-50 rounded-2xl p-6">
        <div class="flex items-start">
            <i data-lucide="lightbulb" class="w-6 h-6 text-blue-600 mr-3 mt-0.5"></i>
            <div>
                <h3 class="font-semibold text-slate-900 mb-2">学习建议</h3>
                <ul class="text-sm text-slate-700 space-y-2">
                    <li>1. 建议按照章节顺序依次学习，夯实基础</li>
                    <li>2. 每完成一个章节后，可以进行章节测试检验学习效果</li>
                    <li>3. 错题会自动收录到错题集，方便后续复习</li>
                    <li>4. 完成所有章节后，可以进行模拟考试全面检验</li>
                </ul>
            </div>
        </div>
    </div>
    
    <!-- 统计数据 -->
    <div class="mt-8 grid md:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i data-lucide="book" class="w-6 h-6 text-blue-600"></i>
                </div>
                <span class="text-xs font-medium text-green-600">全部章节</span>
            </div>
            <div class="text-2xl font-bold text-slate-900"><?= count($chapters) ?></div>
            <div class="text-sm text-slate-600 mt-1">章节总数</div>
        </div>
        
        <div class="bg-white rounded-xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                    <i data-lucide="check-circle" class="w-6 h-6 text-green-600"></i>
                </div>
                <span class="text-xs font-medium text-green-600">已完成</span>
            </div>
            <div class="text-2xl font-bold text-slate-900"><?= isset($completedCount) ? $completedCount : 0 ?></div>
            <div class="text-sm text-slate-600 mt-1">完成章节数</div>
        </div>
        
        <div class="bg-white rounded-xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center">
                    <i data-lucide="file-text" class="w-6 h-6 text-amber-600"></i>
                </div>
                <span class="text-xs font-medium text-amber-600">进行中</span>
            </div>
            <div class="text-2xl font-bold text-slate-900"><?= isset($inProgressCount) ? $inProgressCount : 0 ?></div>
            <div class="text-sm text-slate-600 mt-1">学习中的章节</div>
        </div>
        
        <div class="bg-white rounded-xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i data-lucide="percent" class="w-6 h-6 text-purple-600"></i>
                </div>
                <span class="text-xs font-medium text-purple-600">正确率</span>
            </div>
            <div class="text-2xl font-bold text-slate-900"><?= isset($averageAccuracy) ? $averageAccuracy : 0 ?>%</div>
            <div class="text-sm text-slate-600 mt-1">平均正确率</div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    lucide.createIcons();
});
</script>
