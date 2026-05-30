<!-- 注册页面 -->
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-800 to-blue-600 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full">
        <!-- Logo -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-white rounded-2xl mb-4">
                <i data-lucide="book-open" class="w-10 h-10 text-blue-600"></i>
            </div>
            <h2 class="text-3xl font-bold text-white">免费注册账号</h2>
            <p class="text-blue-100 mt-2">开启高效备考之旅</p>
        </div>
        
        <!-- 注册表单 -->
        <div class="bg-white rounded-2xl shadow-xl p-8">
            <?php if (isset($errors) && !empty($errors)): ?>
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                <div class="flex items-start">
                    <i data-lucide="alert-circle" class="w-5 h-5 text-red-700 mr-2 mt-0.5"></i>
                    <div>
                        <?php foreach ($errors as $error): ?>
                        <p class="text-red-700 text-sm"><?= htmlspecialchars($error) ?></p>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            
            <form method="POST" action="/register" class="space-y-5">
                <?= csrf_field() ?>
                
                <!-- 注册方式选择 -->
                <div class="flex gap-3">
                    <button type="button" id="phone-tab" class="flex-1 py-2.5 text-sm font-medium rounded-lg bg-blue-600 text-white transition-all">
                        手机号注册
                    </button>
                    <button type="button" id="email-tab" class="flex-1 py-2.5 text-sm font-medium rounded-lg bg-slate-100 text-slate-600 hover:bg-slate-200 transition-all cursor-pointer">
                        邮箱注册
                    </button>
                </div>
                
                <!-- 手机号/邮箱输入 -->
                <div>
                    <label for="account" class="block text-sm font-medium text-slate-700 mb-2">
                        <span id="account-label">手机号</span>
                        <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i data-lucide="smartphone" id="account-icon" class="w-5 h-5 text-slate-400"></i>
                        </div>
                        <input 
                            id="account" 
                            name="account" 
                            type="text" 
                            required 
                            value="<?= isset($old['account']) ? htmlspecialchars($old['account']) : '' ?>"
                            class="w-full pl-10 pr-4 py-3 border-2 border-slate-200 rounded-lg focus:border-blue-600 focus:ring-2 focus:ring-blue-200 outline-none transition-all"
                            placeholder="请输入手机号"
                            autofocus
                        >
                    </div>
                </div>
                
                <!-- 验证码（仅手机号需要） -->
                <div id="verify-code-group">
                    <div class="flex gap-2">
                        <div class="flex-1">
                            <label for="verify_code" class="block text-sm font-medium text-slate-700 mb-2">
                                验证码
                                <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i data-lucide="shield" class="w-5 h-5 text-slate-400"></i>
                                </div>
                                <input 
                                    id="verify_code" 
                                    name="verify_code" 
                                    type="text" 
                                    maxlength="6"
                                    class="w-full pl-10 pr-4 py-3 border-2 border-slate-200 rounded-lg focus:border-blue-600 focus:ring-2 focus:ring-blue-200 outline-none transition-all"
                                    placeholder="6 位验证码"
                                >
                            </div>
                        </div>
                        <div class="flex items-end">
                            <button type="button" id="send-code-btn" class="px-4 py-3 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-all disabled:bg-slate-300 disabled:cursor-not-allowed cursor-pointer">
                                获取验证码
                            </button>
                        </div>
                    </div>
                    <p class="text-xs text-slate-500 mt-1">验证码有效期 10 分钟</p>
                </div>
                
                <!-- 昵称输入 -->
                <div>
                    <label for="nickname" class="block text-sm font-medium text-slate-700 mb-2">
                        昵称
                        <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i data-lucide="user" class="w-5 h-5 text-slate-400"></i>
                        </div>
                        <input 
                            id="nickname" 
                            name="nickname" 
                            type="text" 
                            required 
                            value="<?= isset($old['nickname']) ? htmlspecialchars($old['nickname']) : '' ?>"
                            class="w-full pl-10 pr-4 py-3 border-2 border-slate-200 rounded-lg focus:border-blue-600 focus:ring-2 focus:ring-blue-200 outline-none transition-all"
                            placeholder="请输入昵称（2-20 个字符）"
                            minlength="2"
                            maxlength="20"
                        >
                    </div>
                </div>
                
                <!-- 密码输入 -->
                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-2">
                        密码
                        <span class="text-red-500">*</span>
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
                            placeholder="6 位以上，包含字母和数字"
                            minlength="6"
                        >
                    </div>
                    <p class="text-xs text-slate-500 mt-1">密码长度至少 6 位，建议包含字母和数字</p>
                </div>
                
                <!-- 确认密码 -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-2">
                        确认密码
                        <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i data-lucide="lock" class="w-5 h-5 text-slate-400"></i>
                        </div>
                        <input 
                            id="password_confirmation" 
                            name="password_confirmation" 
                            type="password" 
                            required 
                            class="w-full pl-10 pr-4 py-3 border-2 border-slate-200 rounded-lg focus:border-blue-600 focus:ring-2 focus:ring-blue-200 outline-none transition-all"
                            placeholder="请再次输入密码"
                        >
                    </div>
                </div>
                
                <!-- 协议同意 -->
                <div>
                    <label class="flex items-start cursor-pointer">
                        <input 
                            type="checkbox" 
                            name="agree_terms" 
                            required
                            class="w-4 h-4 text-blue-600 border-slate-300 rounded focus:ring-blue-500 mt-1 cursor-pointer"
                        >
                        <span class="ml-2 text-sm text-slate-600">
                            我已阅读并同意
                            <a href="#" class="text-blue-600 hover:underline">《用户协议》</a>
                            和
                            <a href="#" class="text-blue-600 hover:underline">《隐私政策》</a>
                        </span>
                    </label>
                </div>
                
                <!-- 注册按钮 -->
                <button 
                    type="submit" 
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-lg font-semibold hover:shadow-lg transition-all duration-200 flex items-center justify-center cursor-pointer"
                >
                    <i data-lucide="user-plus" class="w-5 h-5 mr-2"></i>
                    免费注册
                </button>
            </form>
            
            <!-- 分隔线 -->
            <div class="relative my-6">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-slate-200"></div>
                </div>
                <div class="relative flex justify-center text-sm">
                    <span class="px-4 bg-white text-slate-500">已有账号？</span>
                </div>
            </div>
            
            <!-- 登录链接 -->
            <a href="/login" class="w-full block text-center bg-slate-100 hover:bg-slate-200 text-slate-700 py-3 rounded-lg font-semibold transition-all duration-200 cursor-pointer">
                立即登录
            </a>
        </div>
        
        <!-- 其他信息 -->
        <div class="mt-6 text-center text-blue-100 text-sm">
            <p>注册即表示您同意我们的</p>
            <div class="mt-1 space-x-2">
                <a href="#" class="underline hover:text-white">用户协议</a>
                <span>和</span>
                <a href="#" class="underline hover:text-white">隐私政策</a>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const phoneTab = document.getElementById('phone-tab');
    const emailTab = document.getElementById('email-tab');
    const accountLabel = document.getElementById('account-label');
    const accountIcon = document.getElementById('account-icon');
    const accountInput = document.getElementById('account');
    const verifyCodeGroup = document.getElementById('verify-code-group');
    
    let usePhone = true;
    
    // 切换注册方式
    phoneTab.addEventListener('click', function() {
        if (!usePhone) {
            usePhone = true;
            phoneTab.className = 'flex-1 py-2.5 text-sm font-medium rounded-lg bg-blue-600 text-white transition-all';
            emailTab.className = 'flex-1 py-2.5 text-sm font-medium rounded-lg bg-slate-100 text-slate-600 hover:bg-slate-200 transition-all cursor-pointer';
            accountLabel.textContent = '手机号';
            accountIcon.setAttribute('data-lucide', 'smartphone');
            accountInput.placeholder = '请输入手机号';
            accountInput.value = '';
            verifyCodeGroup.style.display = 'block';
            lucide.createIcons();
        }
    });
    
    emailTab.addEventListener('click', function() {
        if (usePhone) {
            usePhone = false;
            phoneTab.className = 'flex-1 py-2.5 text-sm font-medium rounded-lg bg-slate-100 text-slate-600 hover:bg-slate-200 transition-all cursor-pointer';
            emailTab.className = 'flex-1 py-2.5 text-sm font-medium rounded-lg bg-blue-600 text-white transition-all';
            accountLabel.textContent = '邮箱';
            accountIcon.setAttribute('data-lucide', 'mail');
            accountInput.placeholder = '请输入邮箱';
            accountInput.value = '';
            verifyCodeGroup.style.display = 'none';
            lucide.createIcons();
        }
    });
        
    // 倒计时
    let countdown = 60;
    const sendCodeBtn = document.getElementById('send-code-btn');
    
    function updateButtonState() {
        if (countdown > 0) {
            sendCodeBtn.disabled = true;
            sendCodeBtn.textContent = `${countdown}s 后重试`;
            countdown--;
            setTimeout(updateButtonState, 1000);
        } else {
            sendCodeBtn.disabled = false;
            sendCodeBtn.textContent = '获取验证码';
            countdown = 60;
        }
    }
    
    sendCodeBtn.addEventListener('click', function() {
        const account = accountInput.value.trim();
        if (!account) {
            alert('请先输入' + (usePhone ? '手机号' : '邮箱'));
            accountInput.focus();
            return;
        }
        if (usePhone && !/^1[3-9]\d{9}$/.test(account)) {
            alert('请输入正确的手机号');
            accountInput.focus();
            return;
        }
        if (!usePhone && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(account)) {
            alert('请输入正确的邮箱地址');
            accountInput.focus();
            return;
        }
        sendCodeBtn.disabled = true;
        alert('验证码已发送（演示环境请查看控制台）');
        updateButtonState();
    });
});
</script>
