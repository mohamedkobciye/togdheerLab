<?php require_once __DIR__ . '/auth.php'; ?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . " | Orbit International College" : "Orbit International College"; ?></title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?php echo BASE; ?>/assets/images/logo/orbit-icon.png">
    
    <!-- Local Fonts -->
    <link rel="stylesheet" href="<?php echo BASE; ?>/assets/vendor/fonts.css">
    
    <!-- Bootstrap 5 CSS -->
    <link href="<?php echo BASE; ?>/assets/vendor/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="<?php echo BASE; ?>/assets/vendor/bootstrap-icons.css">
    
    <!-- Custom Style Sheet -->
    <link rel="stylesheet" href="<?php echo BASE; ?>/assets/css/style.css?v=4">
    <script>try{document.documentElement.setAttribute('data-theme',localStorage.getItem('theme')||'light')}catch(e){}</script>
</head>
<body>
<div class="app-container">
    <?php include_once __DIR__ . '/navbar.php'; ?>
    <div class="main-workspace">
