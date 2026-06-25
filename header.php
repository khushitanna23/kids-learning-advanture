<?php
require_once __DIR__ . '/functions.php';
$current_page = basename($_SERVER['PHP_SELF'], '.php');
$user_stars = $_SESSION['user_stars'] ?? 0;
if (is_logged_in() && function_exists('get_current_user_data')) {
    $u = get_current_user_data();
    if ($u) $user_stars = $u['total_stars'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' | ' : ''; ?><?php echo SITE_NAME; ?> - <?php echo SITE_TAGLINE; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600;700;800&family=Fredoka:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/animations.css">
    <?php if (!empty($extra_css)): ?>
    <link rel="stylesheet" href="<?php echo $extra_css; ?>">
    <?php endif; ?>
</head>
<body class="page-<?php echo $current_page; ?>">
    <!-- Floating background decorations -->
    <div class="sky-decorations" aria-hidden="true">
        <div class="cloud cloud-1"></div>
        <div class="cloud cloud-2"></div>
        <div class="cloud cloud-3"></div>
        <div class="star-float star-1">⭐</div>
        <div class="star-float star-2">✨</div>
        <div class="star-float star-3">🌟</div>
        <div class="balloon balloon-1">🎈</div>
        <div class="balloon balloon-2">🎈</div>
        <div class="shape-float shape-1"></div>
        <div class="shape-float shape-2"></div>
        <div class="shape-float shape-3"></div>
    </div>

    <nav class="main-nav glass-nav" id="mainNav">
        <div class="nav-container">
            <a href="index.php" class="nav-logo">
                <span class="logo-icon">🌱</span>
                <span class="logo-text">Sparkle<span class="logo-accent">Sprout</span></span>
            </a>
            <button class="nav-toggle" id="navToggle" aria-label="Toggle menu">
                <span></span><span></span><span></span>
            </button>
            <ul class="nav-links" id="navLinks">
                <li><a href="index.php" class="<?php echo $current_page === 'index' ? 'active' : ''; ?>">Home</a></li>
                <li><a href="alphabet.php" class="<?php echo $current_page === 'alphabet' ? 'active' : ''; ?>">ABC</a></li>
                <li><a href="numbers.php" class="<?php echo $current_page === 'numbers' ? 'active' : ''; ?>">123</a></li>
                <li><a href="animals.php" class="<?php echo $current_page === 'animals' ? 'active' : ''; ?>">Animals</a></li>
                <li><a href="colors.php" class="<?php echo $current_page === 'colors' ? 'active' : ''; ?>">Colors</a></li>
                <li><a href="games.php" class="<?php echo $current_page === 'games' ? 'active' : ''; ?>">Games</a></li>
                <li><a href="quiz.php" class="<?php echo $current_page === 'quiz' ? 'active' : ''; ?>">Quiz</a></li>
                <li><a href="drawing.php" class="<?php echo $current_page === 'drawing' ? 'active' : ''; ?>">Draw</a></li>
                <?php if (is_logged_in()): ?>
                <li><a href="rewards.php" class="nav-stars">⭐ <?php echo (int)$user_stars; ?></a></li>
                <li><a href="parent-dashboard.php">Parents</a></li>
                <li><a href="logout.php" class="nav-btn-outline">Logout</a></li>
                <?php else: ?>
                <li><a href="login.php" class="nav-btn">Login</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <?php $flash = get_flash(); if ($flash): ?>
    <div class="flash-alert flash-<?php echo $flash['type']; ?>" id="flashAlert">
        <span><?php echo $flash['message']; ?></span>
        <button onclick="this.parentElement.remove()">×</button>
    </div>
    <?php endif; ?>

    <main class="main-content">
