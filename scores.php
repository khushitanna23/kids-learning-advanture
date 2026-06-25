<?php
$page_title = 'Scores';
require_once 'includes/admin-header.php';

$scores = $mysqli->query('
    SELECT qs.id, qs.score, qs.stars, qs.created_at, u.name, u.email
    FROM quiz_scores qs
    JOIN users u ON u.id = qs.user_id
    ORDER BY qs.created_at DESC
    LIMIT 50
');
?>

<h1 style="font-family:var(--font-display);margin-bottom:1.5rem;">Quiz Scores</h1>

<table class="admin-table">
    <thead>
        <tr><th>User</th><th>Email</th><th>Score</th><th>Stars</th><th>Date</th></tr>
    </thead>
    <tbody>
        <?php while ($s = $scores->fetch_assoc()): ?>
        <tr>
            <td><?php echo htmlspecialchars($s['name']); ?></td>
            <td><?php echo htmlspecialchars($s['email']); ?></td>
            <td><?php echo (int)$s['score']; ?></td>
            <td>⭐ <?php echo (int)$s['stars']; ?></td>
            <td><?php echo date('M j, Y H:i', strtotime($s['created_at'])); ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php require_once 'includes/admin-footer.php'; ?>
