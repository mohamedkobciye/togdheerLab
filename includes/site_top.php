<?php
// C:\xampp\htdocs\togdheerLab\includes\site_top.php
// Top navigation for the public front pages (index.php and login.php).
require_once __DIR__ . '/auth.php';
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($siteTitle); ?></title>
    <meta name="description" content="The Orbit International College virtual science lab: free online experiments in physics, chemistry, biology and mathematics.">
    <link rel="icon" type="image/png" href="/togdheerLab/assets/images/logo/orbit-icon.png">
    <link rel="stylesheet" href="/togdheerLab/assets/vendor/fonts.css">
    <link rel="stylesheet" href="/togdheerLab/assets/vendor/bootstrap.min.css">
    <link rel="stylesheet" href="/togdheerLab/assets/vendor/bootstrap-icons.css">
    <link rel="stylesheet" href="/togdheerLab/assets/css/style.css?v=4">
    <link rel="stylesheet" href="/togdheerLab/assets/css/landing.css?v=5">
    <script>try{document.documentElement.setAttribute('data-theme',localStorage.getItem('theme')||'light')}catch(e){}</script>
</head>
<body class="site">
<script>document.body.classList.add('js')</script>
<nav class="navbar navbar-expand-xl site-nav" id="siteNav" aria-label="Main">
    <div class="container-xl">
        <a class="site-brand" href="/togdheerLab/index.php">
            <img src="/togdheerLab/assets/images/logo/orbit.png" alt="" width="36" height="36"> <span>Orbit International College</span>
        </a>
        <div class="site-actions order-xl-3">
            <button type="button" id="theme-toggle-btn" class="theme-switch-wrap" aria-label="Switch between light and dark mode"><i class="bi bi-moon-stars-fill"></i></button>
            <?php if (current_admin()): ?>
            <a class="site-btn site-btn-sm" href="/togdheerLab/admin/index.php">Admin panel</a>
            <form method="post" action="/togdheerLab/logout.php" class="d-none d-sm-block">
                <input type="hidden" name="csrf" value="<?php echo csrf_token(); ?>">
                <button type="submit" class="site-link-btn">Log out</button>
            </form>
            <?php else: ?>
            <a class="site-btn site-btn-sm" href="/togdheerLab/login.php">Login</a>
            <?php endif; ?>
            <button class="site-toggler d-xl-none" type="button" data-bs-toggle="collapse" data-bs-target="#siteMenu" aria-controls="siteMenu" aria-expanded="false" aria-label="Open menu"><i class="bi bi-list"></i></button>
        </div>
        <div class="collapse navbar-collapse order-xl-2" id="siteMenu">
            <ul class="navbar-nav site-menu">
                <li><a href="/togdheerLab/home.php">Labs</a></li>
                <li><a href="/togdheerLab/experiments/index.php">Experiments</a></li>
                <li><a href="/togdheerLab/quizzes/quiz.php">Quizzes</a></li>
                <li><a href="/togdheerLab/calculators.php">Calculators</a></li>
                <li><a href="/togdheerLab/about.php">About</a></li>
                <li><a href="/togdheerLab/contact.php">Contact</a></li>
            </ul>
        </div>
    </div>
</nav>
