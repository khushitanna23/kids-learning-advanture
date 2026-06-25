<?php
$page_title = 'Login';
require_once 'includes/auth.php';

if (is_logged_in()) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = login_user($_POST['email'] ?? '', $_POST['password'] ?? '');
    if ($result['success']) {
        set_flash('success', $result['message']);
        header('Location: index.php');
        exit;
    }
    $error = $result['message'];
}

require_once 'includes/header.php';
?>

<section class="auth-section">
    <div class="auth-card">
        <h1>Welcome Back! 👋</h1>
        <p class="auth-sub">Log in to continue your learning adventure</p>

        <?php if ($error): ?>
        <div class="flash-alert flash-error" style="position:relative;top:0;transform:none;margin-bottom:1rem;left:0;">
            <span><?php echo $error; ?></span>
        </div>
        <?php endif; ?>

        <form method="POST" action="login.php" id="loginForm">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required placeholder="parent@email.com" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required placeholder="Your secret password">
            </div>
            <button type="submit" class="btn-primary">Log In 🚀</button>
        </form>
        <p class="auth-link">New here? <a href="signup.php">Create an account</a></p>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
