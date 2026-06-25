<?php
$page_title = 'Content';
require_once 'includes/admin-header.php';
?>

<h1 style="font-family:var(--font-display);margin-bottom:1.5rem;">Learning Content Overview</h1>

<div class="glass-card">
    <p style="margin-bottom:1.5rem;">Static learning content is built into the website pages. Use this panel as a reference for available sections.</p>

    <table class="admin-table">
        <thead>
            <tr><th>Section</th><th>Page</th><th>Items</th><th>Status</th></tr>
        </thead>
        <tbody>
            <tr><td>🔤 Alphabet</td><td>alphabet.php</td><td>26 letters A–Z</td><td>✅ Live</td></tr>
            <tr><td>🔢 Numbers</td><td>numbers.php</td><td>1–10</td><td>✅ Live</td></tr>
            <tr><td>🐾 Animals</td><td>animals.php</td><td>12 animals</td><td>✅ Live</td></tr>
            <tr><td>🎨 Colors</td><td>colors.php</td><td>10 colors + game</td><td>✅ Live</td></tr>
            <tr><td>🎮 Games</td><td>games.php</td><td>4 mini games</td><td>✅ Live</td></tr>
            <tr><td>🧠 Quiz</td><td>quiz.php</td><td>Dynamic from DB</td><td>✅ Live</td></tr>
            <tr><td>✏️ Drawing</td><td>drawing.php</td><td>Canvas board</td><td>✅ Live</td></tr>
        </tbody>
    </table>

    <p style="margin-top:1.5rem;color:var(--text-light);">
        To add quiz content, go to <a href="questions.php" style="color:var(--pink-dark);font-weight:700;">Quiz Questions</a>.
        To extend alphabet/numbers, edit the respective PHP files.
    </p>
</div>

<?php require_once 'includes/admin-footer.php'; ?>
