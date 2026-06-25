<?php
require_once __DIR__ . '/../../includes/functions.php';

if (empty($_SESSION['admin_id']) && basename($_SERVER['PHP_SELF']) !== 'login.php') {
    header('Location: login.php');
    exit;
}
$admin_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Admin'; ?> | SparkleSprout Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/main.css">
    <style>
        .admin-layout { display:flex; min-height:100vh; padding-top:0; }
        .admin-sidebar {
            width:240px; background:linear-gradient(180deg,#9575FF,#6ECFFF);
            padding:1.5rem; color:#fff; flex-shrink:0;
        }
        .admin-sidebar a {
            display:block; padding:0.75rem 1rem; color:#fff; text-decoration:none;
            border-radius:10px; margin-bottom:0.25rem; font-weight:600;
        }
        .admin-sidebar a:hover, .admin-sidebar a.active { background:rgba(255,255,255,0.25); }
        .admin-main { flex:1; padding:2rem; background:#f8fafc; }
        .admin-table { width:100%; border-collapse:collapse; background:#fff; border-radius:12px; overflow:hidden; }
        .admin-table th, .admin-table td { padding:0.85rem 1rem; text-align:left; border-bottom:1px solid #E2E8F0; }
        .admin-table th { background:#EDE7FF; font-family:var(--font-display); }
        .admin-stat { display:inline-block; padding:1.5rem 2rem; background:#fff; border-radius:16px; margin:0.5rem; box-shadow:var(--shadow-soft); }
    </style>
</head>
<body>
<div class="admin-layout">
    <?php if (!empty($_SESSION['admin_id'])): ?>
    <aside class="admin-sidebar">
        <h2 style="font-family:var(--font-display);margin-bottom:1.5rem;">🌱 Admin</h2>
        <a href="dashboard.php" class="<?php echo $admin_page === 'dashboard' ? 'active' : ''; ?>">Dashboard</a>
        <a href="users.php" class="<?php echo $admin_page === 'users' ? 'active' : ''; ?>">Users</a>
        <a href="questions.php" class="<?php echo $admin_page === 'questions' ? 'active' : ''; ?>">Quiz Questions</a>
        <a href="scores.php" class="<?php echo $admin_page === 'scores' ? 'active' : ''; ?>">Scores</a>
        <a href="content.php" class="<?php echo $admin_page === 'content' ? 'active' : ''; ?>">Content</a>
        <a href="logout.php" style="margin-top:2rem;">Logout</a>
        <a href="../index.php" style="margin-top:0.5rem;opacity:0.8;">← View Site</a>
    </aside>
    <?php endif; ?>
    <div class="admin-main">
