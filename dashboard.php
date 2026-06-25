<?php
$page_title = 'Dashboard';
require_once 'includes/admin-header.php';

$stats = [];
$stats['users'] = $mysqli->query('SELECT COUNT(*) as c FROM users')->fetch_assoc()['c'];
$stats['scores'] = $mysqli->query('SELECT COUNT(*) as c FROM quiz_scores')->fetch_assoc()['c'];
$stats['activities'] = $mysqli->query('SELECT COUNT(*) as c FROM activities')->fetch_assoc()['c'];
$stats['questions'] = $mysqli->query('SELECT COUNT(*) as c FROM quiz_questions WHERE is_active=1')->fetch_assoc()['c'];
?>

<h1 style="font-family:var(--font-display);margin-bottom:1.5rem;">Admin Dashboard</h1>

<div class="reveal">
    <div class="admin-stat"><strong style="font-size:2rem;"><?php echo $stats['users']; ?></strong><br>Registered Users</div>
    <div class="admin-stat"><strong style="font-size:2rem;"><?php echo $stats['scores']; ?></strong><br>Quiz Attempts</div>
    <div class="admin-stat"><strong style="font-size:2rem;"><?php echo $stats['activities']; ?></strong><br>Activities Logged</div>
    <div class="admin-stat"><strong style="font-size:2rem;"><?php echo $stats['questions']; ?></strong><br>Active Questions</div>
</div>

<div class="glass-card" style="margin-top:2rem;">
    <h3 style="font-family:var(--font-display);margin-bottom:1rem;">Quick Actions</h3>
    <a href="questions.php" class="btn-primary" style="margin-right:0.5rem;">Add Quiz Question</a>
    <a href="users.php" class="btn-secondary">Manage Users</a>
</div>

<?php require_once 'includes/admin-footer.php'; ?>
