<!-- 登录页面 -->
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-800 to-blue-600 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full">
        <!-- Logo -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-white rounded-2xl mb-4">
                <i data-lucide="book-open" class="w-10 h-10 text-blue-600"></i>
            </div>
            <h2 class="text-3xl font-bold text-white">科目一在线考试</h2>
            <p class="text-blue-100 mt-2">登录账号，继续学习</p>
        </div>
        
        <!-- 登录表单 -->
        <div class="bg-white rounded-2xl shadow-xl p-8">
            <?php if (isset($error)): ?>
            <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg flex items-center">
                <i data-lucide="alert-circle" class="w-5 h-5 mr-2"></i>
                <?= htmlspecialchars($error) ?>
            </div>
            <?php endif; ?>
            
            <?php if (isset($success)): ?>
            <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg flex items-center">
                <i data-lucide="check-circle" class="w-5 h-5 mr-2"></i>
                <?= htmlspecialchars($success) ?>
            </div>
            <?php endif; ?>
            
            <form method="POST" action="/login" class="space-y-6">
                <?= csrf_field() ?>
                
                <!-- 账号输入 -->
                <div>
                    <label for="account" class="block text-sm font-medium text-slate-700 mb-2">
                        手机号 / 邮箱
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i data-lucide="user" class="w-5 h-5 text-slate-400"></i>
                        </div>
                        <input 
                            id="account" 
                            name="account" 
                            type="text" 
                            required 
                            value="<?= isset($old['account']) ? htmlspecialchars($old['account']) : '' ?>"
                            class="w-full pl-10 pr-4 py-3 border-2 border-slate-200 rounded-lg focus:border-blue-600 focus:ring-2 focus:ring-blue-200 outline-none transition-all"
                            placeholder="请输入手机号或邮箱"
                            autofocus
                        >
                    </div>
                </div>
                
                <!-- 密码输入 -->
                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-2">
                        密码
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i data-lucide="lock" class="w-5 h-5 text-slate-400"></i>
                        </div>
                        <input 
                            id="password" 
                            name="password" 
                            type="password" 
                            required 
                            class="w-full pl-10 pr-4 py-3 border-2 border-slate-200 rounded-lg focus:border-blue-600 focus:ring-2 focus:ring-blue-200 outline-none transition-all"
                            placeholder="请输入密码"
                        >
                    </div>
                </div>
                
                <!-- 记住我 + 忘记密码 -->
                <div class="flex items-center justify-between">
                    <label class="flex items-center cursor-pointer">
                        <input 
                            type="checkbox" 
                            name="remember" 
                            class="w-4 h-4 text-blue-600 border-slate-300 rounded focus:ring-blue-500 cursor-pointer"
                        >
                        <span class="ml-2 text-sm text-slate-600">记住我（7 天）</span>
                    </label>
                    <a href="/reset-password" class="text-sm text-blue-600 hover:underline font-medium">
                        忘记密码？
                    </a>
                </div>
                
                <!-- 登录按钮 -->
                <button 
                    type="submit" 
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-lg font-semibold hover:shadow-lg transition-all duration-200 flex items-center justify-center cursor-pointer"
                >
                    <i data-lucide="log-in" class="w-5 h-5 mr-2"></i>
                    登录
                </button>
            </form>
            
            <!-- 分隔线 -->
            <div class="relative my-6">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-slate-200"></div>
                </div>
                <div class="relative flex justify-center text-sm">
                    <span class="px-4 bg-white text-slate-500">还没有账号？</span>
                </div>
            </div>
            
            <!-- 注册链接 -->
            <a href="/register" class="w-full block text-center bg-slate-100 hover:bg-slate-200 text-slate-700 py-3 rounded-lg font-semibold transition-all duration-200 cursor-pointer">
                免费注册账号
            </a>
        </div>
        
        <!-- 其他信息 -->
        <div class="mt-6 text-center text-blue-100 text-sm">
            <p>登录即表示您同意我们的</p>
            <div class="mt-1 space-x-2">
                <a href="#" class="underline hover:text-white">用户协议</a>
                <span>和</span>
                <a href="#" class="underline hover:text-white">隐私政策</a>
            </div>
        </div>
    </div>
</div>

<script>
    // 密码可见性切换（可选功能）
    document.addEventListener('DOMContentLoaded', function() {
        const passwordInput = document.getElementById('password');
        
        // 如果有错误，聚焦到账号输入框
        const hasError = <?= isset($error) ? 'true' : 'false' ?>;
        if (hasError) {
            document.getElementById('account').focus();
        }
    });
</script>
