<!-- 练习页面模板（完整版） -->
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title : '在线练习' ?> - 科目一在线考试系统</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Open+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Open Sans', 'Microsoft YaHei', sans-serif; }
        h1, h2, h3, h4, h5, h6 { font-family: 'Poppins', 'Microsoft YaHei', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #1E40AF 0%, #3B82F6 100%); }
    </style>
    <?= csrf_meta() ?>
</head>
<body class="bg-slate-50">
    <!-- 复用主布局导航 -->
    <?php
    $user = current_user();
    echo partial('header/main', ['user' => $user]);
    ?>
    
    <!-- 练习头部 -->
    <?php
    $currentQuestion = 1;
    $totalQuestions = 100;
    $progress = 1;
    include __DIR__ . '/exam/header.php';
    ?>
    
    <!-- 主内容区 -->
    <main class="pt-40 pb-20 md:pt-28">
        <?php
        // 题目卡片
        include __DIR__ . '/practice/question-card.php';
        ?>
    </main>
    
    <script>
        lucide.createIcons();
    </script>
</body>
</html>
