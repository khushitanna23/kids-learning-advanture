<?php
$page_title = 'Quiz';
$extra_js = 'js/quiz.js';
require_once 'includes/functions.php';
require_once 'includes/header.php';
?>

<div class="page-hero reveal">
    <span class="page-emoji">🧠</span>
    <h1>Brain Quiz Challenge</h1>
    <p>Answer questions and collect reward stars!</p>
    <div class="section-divider"></div>
</div>

<section class="section" style="padding-top:1rem;">
    <div class="quiz-container glass-card reveal" id="quizApp">
        <div id="quizStart">
            <p style="text-align:center;font-size:1.2rem;margin-bottom:1.5rem;">
                <?php if (is_logged_in()): ?>
                Ready, <?php echo htmlspecialchars($_SESSION['user_name']); ?>? Your scores will be saved! ⭐
                <?php else: ?>
                Play now! <a href="login.php" style="color:var(--pink-dark);font-weight:700;">Log in</a> to save scores.
                <?php endif; ?>
            </p>
            <button class="btn-primary" style="display:block;margin:0 auto;" id="startQuizBtn">Start Quiz 🚀</button>
        </div>
        <div id="quizPlay" style="display:none;">
            <div class="quiz-progress">
                <div class="quiz-progress-bar" id="quizProgressBar"></div>
            </div>
            <p style="text-align:center;font-weight:700;color:var(--text-light);margin-bottom:1rem;">
                Question <span id="quizCurrent">1</span> of <span id="quizTotal">8</span>
            </p>
            <h3 class="quiz-question" id="quizQuestion"></h3>
            <div class="quiz-options" id="quizOptions"></div>
        </div>
        <div id="quizResult" class="quiz-result" style="display:none;">
            <h2 style="font-family:var(--font-display);font-size:2.5rem;">Quiz Complete! 🎉</h2>
            <div class="result-stars" id="resultStars"></div>
            <p style="font-size:1.3rem;margin:1rem 0;" id="resultScore"></p>
            <button class="btn-primary" id="retryQuiz">Try Again 🔄</button>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
