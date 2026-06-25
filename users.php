<?php
$page_title = 'Users';
require_once 'includes/admin-header.php';

// Delete user
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $mysqli->query("DELETE FROM users WHERE id = $id");
    set_flash('success', 'User deleted.');
    header('Location: users.php');
    exit;
}

$users = $mysqli->query('SELECT id, name, email, total_stars, created_at FROM users ORDER BY created_at DESC');
?>

<h1 style="font-family:var(--font-display);margin-bottom:1.5rem;">Manage Users</h1>

<?php $flash = get_flash(); if ($flash): ?>
<div class="flash-alert flash-<?php echo $flash['type']; ?>" style="position:relative;transform:none;left:0;margin-bottom:1rem;">
    <?php echo $flash['message']; ?>
</div>
<?php endif; ?>

<table class="admin-table">
    <thead>
        <tr><th>ID</th><th>Name</th><th>Email</th><th>Stars</th><th>Joined</th><th>Action</th></tr>
    </thead>
    <tbody>
        <?php while ($u = $users->fetch_assoc()): ?>
        <tr>
            <td><?php echo $u['id']; ?></td>
            <td><?php echo htmlspecialchars($u['name']); ?></td>
            <td><?php echo htmlspecialchars($u['email']); ?></td>
            <td>⭐ <?php echo $u['total_stars']; ?></td>
            <td><?php echo date('M j, Y', strtotime($u['created_at'])); ?></td>
            <td>
                <a href="users.php?delete=<?php echo $u['id']; ?>"
                   onclick="return confirm('Delete this user?')"
                   style="color:#C41E5A;font-weight:600;">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php require_once 'includes/admin-footer.php'; ?>
