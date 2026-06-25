<?php
$page_title = 'Parent Dashboard';
require_once 'includes/functions.php';
require_login();

$user = get_current_user_data();
$user_id = (int)$user['id'];

// Fetch quiz scores
$stmt = $mysqli->prepare('SELECT score, stars FROM quiz_scores WHERE user_id = ? LIMIT 10');
$stmt->bind_param('i', $user_id);
$stmt->execute();
$quiz_scores = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Fetch activities
$stmt2 = $mysqli->prepare('SELECT activity_type, activity_name, stars_earned FROM activities WHERE user_id = ? LIMIT 15');
$stmt2->bind_param('i', $user_id);
$stmt2->execute();
$activities = $stmt2->get_result()->fetch_all(MYSQLI_ASSOC);

// Stats
$stmt3 = $mysqli->prepare('SELECT COUNT(*) as total FROM activities WHERE user_id = ?');
$stmt3->bind_param('i', $user_id);
$stmt3->execute();
$activity_count = $stmt3->get_result()->fetch_assoc()['total'];

$stmt4 = $mysqli->prepare('SELECT AVG(score) as avg_score, MAX(score) as best_score FROM quiz_scores WHERE user_id = ?');
$stmt4->bind_param('i', $user_id);
$stmt4->execute();
$quiz_stats = $stmt4->get_result()->fetch_assoc();

$progress = learning_progress((int)$activity_count);

require_once 'includes/header.php';
?>

<h1>Parent Dashboard</h1>

<div>
    <h2>Total Stars: <?php echo (int)$user['total_stars']; ?></h2>
    <h2>Activities: <?php echo (int)$activity_count; ?></h2>
    <h2>Best Score: <?php echo (int)$quiz_stats['best_score']; ?></h2>
    <h2>Progress: <?php echo $progress; ?>%</h2>
</div>

<h3>Quiz Scores</h3>

<?php if(empty($quiz_scores)): ?>
<p>No quiz scores yet</p>
<?php else: ?>
<ul>
<?php foreach($quiz_scores as $q): ?>
<li>
Score: <?php echo $q['score']; ?> |
Stars: <?php echo $q['stars']; ?>
</li>
<?php endforeach; ?>
</ul>
<?php endif; ?>

<h3>Activities</h3>

<?php if(empty($activities)): ?>
<p>No activities yet</p>
<?php else: ?>
<ul>
<?php foreach($activities as $a): ?>
<li>
<?php echo $a['activity_name']; ?>
(<?php echo $a['activity_type']; ?>)
+<?php echo $a['stars_earned']; ?>⭐
</li>
<?php endforeach; ?>
</ul>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>