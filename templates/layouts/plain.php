<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title . ' - ' : '' ?>科目一在线考试系统</title>
    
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
    
    <!-- CSRF Token -->
    <?php if (function_exists('csrf_meta')): ?>
        <?= csrf_meta() ?>
    <?php endif; ?>
</head>
<body class="bg-slate-50">
    <?= $content ?>
    
    <script>
        lucide.createIcons();
    </script>
</body>
</html>
