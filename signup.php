<?php
$page_title = 'Sign Up';
require_once 'includes/auth.php';

if (is_logged_in()) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = register_user(
        $_POST['name'] ?? '',
        $_POST['email'] ?? '',
        $_POST['password'] ?? '',
        $_POST['confirm_password'] ?? ''
    );
    if ($result['success']) {
        set_flash('success', $result['message']);
        header('Location: login.php');
        exit;
    }
    $error = $result['message'];
}

require_once 'includes/header.php';
?>

<section class="auth-section">
    <div class="auth-card">
        <h1>Join SparkleSprout! 🌱</h1>
        <p class="auth-sub">Create an account for your little learner</p>

        <?php if ($error): ?>
        <div class="flash-alert flash-error" style="position:relative;top:0;transform:none;margin-bottom:1rem;left:0;">
            <span><?php echo $error; ?></span>
        </div>
        <?php endif; ?>

        <form method="POST" action="signup.php" id="signupForm">
            <div class="form-group">
                <label for="name">Child's Name (or Family Name)</label>
                <input type="text" id="name" name="name" required placeholder="e.g. Lily" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label for="email">Parent Email</label>
                <input type="email" id="email" name="email" required placeholder="parent@email.com" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label for="password">Password (min 6 characters)</label>
                <input type="password" id="password" name="password" required minlength="6" placeholder="Create a password">
            </div>
            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" required placeholder="Type password again">
            </div>
            <button type="submit" class="btn-primary">Sign Up Free ✨</button>
        </form>
        <p class="auth-link">Already have an account? <a href="login.php">Log in</a></p>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
