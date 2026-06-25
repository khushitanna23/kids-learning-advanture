<?php
$page_title = 'Quiz Questions';
require_once 'includes/admin-header.php';

// Add question
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_question'])) {
    $q = trim($_POST['question'] ?? '');
    $a = trim($_POST['option_a'] ?? '');
    $b = trim($_POST['option_b'] ?? '');
    $c = trim($_POST['option_c'] ?? '');
    $d = trim($_POST['option_d'] ?? '');
    $correct = strtolower(trim($_POST['correct_option'] ?? 'a'));
    $cat = trim($_POST['category'] ?? 'general');

    $stmt = $mysqli->prepare('INSERT INTO quiz_questions (question, option_a, option_b, option_c, option_d, correct_option, category) VALUES (?,?,?,?,?,?,?)');
    $stmt->bind_param('sssssss', $q, $a, $b, $c, $d, $correct, $cat);
    $stmt->execute();
    set_flash('success', 'Question added!');
    header('Location: questions.php');
    exit;
}

// Toggle active
if (isset($_GET['toggle']) && is_numeric($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    $mysqli->query("UPDATE quiz_questions SET is_active = NOT is_active WHERE id = $id");
    header('Location: questions.php');
    exit;
}

// Delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $mysqli->query('DELETE FROM quiz_questions WHERE id = ' . (int)$_GET['delete']);
    set_flash('success', 'Question deleted.');
    header('Location: questions.php');
    exit;
}

$questions = $mysqli->query('SELECT * FROM quiz_questions ORDER BY id DESC');
?>

<h1 style="font-family:var(--font-display);margin-bottom:1.5rem;">Quiz Questions</h1>

<?php $flash = get_flash(); if ($flash): ?>
<div class="flash-alert flash-success" style="position:relative;transform:none;left:0;margin-bottom:1rem;"><?php echo $flash['message']; ?></div>
<?php endif; ?>

<div class="glass-card" style="margin-bottom:2rem;">
    <h3 style="font-family:var(--font-display);margin-bottom:1rem;">Add New Question</h3>
    <form method="POST">
        <div class="form-group">
            <label>Question</label>
            <textarea name="question" rows="2" required></textarea>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
            <div class="form-group"><label>Option A</label><input name="option_a" required></div>
            <div class="form-group"><label>Option B</label><input name="option_b" required></div>
            <div class="form-group"><label>Option C</label><input name="option_c" required></div>
            <div class="form-group"><label>Option D</label><input name="option_d" required></div>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
            <div class="form-group">
                <label>Correct Answer</label>
                <select name="correct_option">
                    <option value="a">A</option><option value="b">B</option>
                    <option value="c">C</option><option value="d">D</option>
                </select>
            </div>
            <div class="form-group">
                <label>Category</label>
                <input name="category" value="general" placeholder="alphabet, animals, etc.">
            </div>
        </div>
        <button type="submit" name="add_question" class="btn-primary">Add Question ✨</button>
    </form>
</div>

<table class="admin-table">
    <thead>
        <tr><th>Question</th><th>Correct</th><th>Category</th><th>Status</th><th>Actions</th></tr>
    </thead>
    <tbody>
        <?php while ($row = $questions->fetch_assoc()): ?>
        <tr>
            <td><?php echo htmlspecialchars(substr($row['question'], 0, 60)); ?>...</td>
            <td><?php echo strtoupper($row['correct_option']); ?></td>
            <td><?php echo htmlspecialchars($row['category']); ?></td>
            <td><?php echo $row['is_active'] ? '✅ Active' : '❌ Off'; ?></td>
            <td>
                <a href="?toggle=<?php echo $row['id']; ?>">Toggle</a> |
                <a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete?')" style="color:red;">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php require_once 'includes/admin-footer.php'; ?>
