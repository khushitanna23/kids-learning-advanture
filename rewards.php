<?php
$page_title = 'Rewards';
require_once 'includes/functions.php';

$user = get_current_user_data();
$total_stars = $user ? (int)$user['total_stars'] : 0;
$badges = get_achievements($total_stars);
$progress = learning_progress($total_stars);

// All possible badges for display
$all_badges = [
    ['name' => 'First Spark', 'icon' => '✨', 'desc' => 'Earn 5 stars', 'need' => 5],
    ['name' => 'Bright Star', 'icon' => '🌟', 'desc' => 'Earn 15 stars', 'need' => 15],
    ['name' => 'Super Learner', 'icon' => '🚀', 'desc' => 'Earn 30 stars', 'need' => 30],
    ['name' => 'Rainbow Hero', 'icon' => '🌈', 'desc' => 'Earn 50 stars', 'need' => 50],
    ['name' => 'Cosmic Champion', 'icon' => '👑', 'desc' => 'Earn 100 stars', 'need' => 100],
];

require_once 'includes/header.php';
?>

<div class="page-hero reveal">
    <span class="page-emoji">🏆</span>
    <h1>Star Rewards</h1>
    <p>Collect stars and unlock amazing badges!</p>
    <div class="section-divider"></div>
</div>

<section class="section rewards-hero reveal">
    <div class="star-counter">⭐ <?php echo $total_stars; ?></div>
    <p style="font-size:1.2rem;color:var(--text-light);">Total Stars Earned</p>
    <?php if (!is_logged_in()): ?>
    <p style="margin-top:1rem;"><a href="login.php" class="btn-primary">Log in to track stars</a></p>
    <?php endif; ?>

    <div class="progress-track">
        <div class="progress-fill" style="width:<?php echo $progress; ?>%"></div>
    </div>
    <p style="font-weight:600;color:var(--purple-dark);">Learning Progress: <?php echo $progress; ?>%</p>
</section>

<section class="section" style="padding-top:0;">
    <div class="section-header reveal">
        <h2>Achievement Badges</h2>
        <p>Keep learning to unlock them all!</p>
    </div>
    <div class="badges-grid reveal">
        <?php foreach ($all_badges as $b):
            $unlocked = $total_stars >= $b['need'];
        ?>
        <div class="badge-card <?php echo $unlocked ? 'unlocked' : 'locked'; ?>">
            <div class="badge-icon"><?php echo $b['icon']; ?></div>
            <div class="badge-name"><?php echo $b['name']; ?></div>
            <p style="font-size:0.85rem;color:var(--text-light);margin-top:0.25rem;"><?php echo $b['desc']; ?></p>
            <?php if (!$unlocked): ?>
            <p style="font-size:0.8rem;margin-top:0.5rem;"><?php echo $b['need'] - $total_stars; ?> more stars needed</p>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="section" style="padding-top:0;">
    <div class="glass-card reveal" style="text-align:center;max-width:600px;margin:0 auto;">
        <h3 style="font-family:var(--font-display);font-size:1.5rem;margin-bottom:1rem;">How to Earn Stars ⭐</h3>
        <p>🎮 Play mini games &nbsp;|&nbsp; 🧠 Complete quizzes &nbsp;|&nbsp; 🔤 Learn ABC & numbers</p>
        <p style="margin-top:0.75rem;">🎨 Draw pictures &nbsp;|&nbsp; 🎨 Win color games &nbsp;|&nbsp; 🐾 Explore animals</p>
        <a href="alphabet.php" class="btn-primary" style="margin-top:1.5rem;">Start Earning Stars 🚀</a>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
