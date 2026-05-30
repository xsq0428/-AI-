<!-- Hero 区域 -->
<section class="gradient-bg py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <!-- 左侧文案 -->
            <div class="text-white">
                <h1 class="text-4xl md:text-5xl font-bold leading-tight mb-6">
                    高效备考<br/>一次通过科目一
                </h1>
                <p class="text-lg text-blue-100 mb-8">
                    1500+ 官方题库 | 智能错题本 | 全真模拟考试 | 学习进度追踪
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="/practice" class="bg-white text-blue-800 px-8 py-4 rounded-xl font-semibold hover:bg-blue-50 transition-all duration-200 shadow-lg hover:shadow-xl text-center cursor-pointer">
                        立即开始练习
                    </a>
                    <a href="/practice/chapters" class="bg-blue-500 bg-opacity-30 border-2 border-white text-white px-8 py-4 rounded-xl font-semibold hover:bg-opacity-40 transition-all duration-200 text-center cursor-pointer backdrop-blur-sm">
                        先看看题库
                    </a>
                </div>
                <div class="mt-8 flex items-center space-x-6 text-sm">
                    <div class="flex items-center">
                        <i data-lucide="users" class="w-5 h-5 mr-2"></i>
                        <span>10W+ 用户</span>
                    </div>
                    <div class="flex items-center">
                        <i data-lucide="check-circle" class="w-5 h-5 mr-2"></i>
                        <span>95% 通过率</span>
                    </div>
                    <div class="flex items-center">
                        <i data-lucide="star" class="w-5 h-5 mr-2"></i>
                        <span>4.9 评分</span>
                    </div>
                </div>
            </div>
            
            <!-- 右侧插图 -->
            <div class="hidden md:block">
                <div class="bg-white bg-opacity-10 backdrop-blur-sm rounded-3xl p-6">
                    <div class="bg-white rounded-2xl p-6 shadow-2xl">
                        <!-- 模拟答题卡片 -->
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-slate-500">第 1 题 / 共 100 题</span>
                                <span class="text-sm font-medium text-blue-600">剩余：44:58</span>
                            </div>
                            <div class="h-3 bg-slate-200 rounded-full overflow-hidden">
                                <div class="w-1 h-full bg-blue-600 rounded-full"></div>
                            </div>
                            <div class="p-4 bg-blue-50 rounded-lg border-l-4 border-blue-600">
                                <p class="font-medium text-slate-900 mb-3">驾驶机动车在路口遇到这种情况如何行驶？</p>
                                <div class="space-y-2">
                                    <button class="w-full text-left px-4 py-3 bg-white rounded-lg border-2 border-green-500 bg-green-50 text-green-700 font-medium">
                                        ✓ A. 停车等待
                                    </button>
                                    <button class="w-full text-left px-4 py-3 bg-white rounded-lg border border-slate-200 text-slate-600">
                                        B. 加速通过
                                    </button>
                                </div>
                                <div class="mt-3 text-sm text-slate-600">
                                    <i data-lucide="info" class="w-4 h-4 inline mr-1"></i>
                                    答对了！继续保持
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 功能模块 -->
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-slate-900 mb-4">全面的学习功能</h2>
            <p class="text-slate-600 max-w-2xl mx-auto">
                从基础练习到模拟考试，从错题整理到进度追踪，为您提供一站式备考服务
            </p>
        </div>
        
        <div class="grid md:grid-cols-3 gap-8">
            <!-- 功能 1: 顺序练习 -->
            <a href="/practice" class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-xl transition-shadow cursor-pointer block no-underline">
                <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-6">
                    <i data-lucide="book-open" class="w-8 h-8 text-blue-600"></i>
                </div>
                <h3 class="text-xl font-semibold text-slate-900 mb-3">顺序练习</h3>
                <p class="text-slate-600 mb-4">
                    按章节顺序系统学习，夯实基础知识，适合初次备考学员
                </p>
                <div class="flex items-center text-blue-600 font-medium">
                    <span>开始学习</span>
                    <i data-lucide="arrow-right" class="w-5 h-5 ml-2"></i>
                </div>
            </a>

            <!-- 功能 2: 模拟考试 -->
            <a href="/exam" class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-xl transition-shadow cursor-pointer block no-underline">
                <div class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center mb-6">
                    <i data-lucide="clipboard-check" class="w-8 h-8 text-green-600"></i>
                </div>
                <h3 class="text-xl font-semibold text-slate-900 mb-3">模拟考试</h3>
                <p class="text-slate-600 mb-4">
                    全真模拟真实考试环境，100 道题 45 分钟，提前适应考试节奏
                </p>
                <div class="flex items-center text-green-600 font-medium">
                    <span>开始考试</span>
                    <i data-lucide="arrow-right" class="w-5 h-5 ml-2"></i>
                </div>
            </a>

            <!-- 功能 3: 错题集 -->
            <a href="/profile/wrong-questions" class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-xl transition-shadow cursor-pointer block no-underline">
                <div class="w-14 h-14 bg-amber-100 rounded-xl flex items-center justify-center mb-6">
                    <i data-lucide="circle-x" class="w-8 h-8 text-amber-600"></i>
                </div>
                <h3 class="text-xl font-semibold text-slate-900 mb-3">错题集</h3>
                <p class="text-slate-600 mb-4">
                    智能收集错题，针对性强化练习，消灭知识盲点
                </p>
                <div class="flex items-center text-amber-600 font-medium">
                    <span>查看错题</span>
                    <i data-lucide="arrow-right" class="w-5 h-5 ml-2"></i>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- 数据统计 -->
<section class="py-16 bg-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-4 gap-8">
            <div class="text-center">
                <div class="text-4xl font-bold text-blue-600 mb-2">1500+</div>
                <div class="text-slate-600">官方题库</div>
            </div>
            <div class="text-center">
                <div class="text-4xl font-bold text-green-600 mb-2">10W+</div>
                <div class="text-slate-600">注册用户</div>
            </div>
            <div class="text-center">
                <div class="text-4xl font-bold text-amber-600 mb-2">95%</div>
                <div class="text-slate-600">通过率</div>
            </div>
            <div class="text-center">
                <div class="text-4xl font-bold text-purple-600 mb-2">4.9</div>
                <div class="text-slate-600">用户评分</div>
            </div>
        </div>
    </div>
</section>

<!-- CTA 区域 -->
<section class="py-20">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <?php if (isset($user) && $user): ?>
        <h2 class="text-3xl font-bold text-slate-900 mb-6">准备好继续学习了吗？</h2>
        <p class="text-slate-600 mb-8 text-lg">
            继续您的备考之旅，向着驾照梦想前进
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="/practice" class="bg-blue-600 hover:bg-blue-700 text-white px-12 py-4 rounded-xl font-semibold text-lg hover:shadow-lg transition-all duration-200 inline-block">
                继续练习
            </a>
            <a href="/exam" class="bg-white border-2 border-blue-600 text-blue-600 px-12 py-4 rounded-xl font-semibold text-lg hover:bg-blue-50 transition-all duration-200 inline-block">
                模拟考试
            </a>
        </div>
        <?php else: ?>
        <h2 class="text-3xl font-bold text-slate-900 mb-6">准备好开始学习了吗？</h2>
        <p class="text-slate-600 mb-8 text-lg">
            免费注册账号，立即开始高效备考
        </p>
        <a href="/register" class="bg-blue-600 hover:bg-blue-700 text-white px-12 py-4 rounded-xl font-semibold text-lg hover:shadow-lg transition-all duration-200 inline-block">
            免费注册账号
        </a>
        <p class="mt-4 text-sm text-slate-500">
            已有账号？<a href="/login" class="text-blue-600 hover:underline">立即登录</a>
        </p>
        <?php endif; ?>
    </div>
</section>
