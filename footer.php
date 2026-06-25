    </main>

    <footer class="site-footer">
        <div class="footer-wave"></div>
        <div class="footer-container">
            <div class="footer-brand">
                <span class="footer-logo">🌱 SparkleSprout</span>
                <p>Where little minds bloom with joy!</p>
            </div>
            <div class="footer-links">
                <h4>Learn</h4>
                <a href="alphabet.php">Alphabet</a>
                <a href="numbers.php">Numbers</a>
                <a href="animals.php">Animals</a>
                <a href="colors.php">Colors</a>
            </div>
            <div class="footer-links">
                <h4>Play</h4>
                <a href="games.php">Mini Games</a>
                <a href="quiz.php">Quiz</a>
                <a href="drawing.php">Drawing</a>
                <a href="rewards.php">Rewards</a>
            </div>
            <div class="footer-links">
                <h4>Account</h4>
                <a href="login.php">Login</a>
                <a href="signup.php">Sign Up</a>
                <a href="parent-dashboard.php">Parent Dashboard</a>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© <?php echo date('Y'); ?> SparkleSprout Kids Learning. Made with 💛 for curious explorers ages 3–10.</p>
        </div>
        <div class="footer-characters" aria-hidden="true">
            <span class="bounce-char">🦊</span>
            <span class="bounce-char delay-1">🐰</span>
            <span class="bounce-char delay-2">🐻</span>
            <span class="bounce-char delay-3">🦉</span>
        </div>
    </footer>

    <script src="js/main.js"></script>
    <?php if (!empty($extra_js)): ?>
    <script src="<?php echo $extra_js; ?>"></script>
    <?php endif; ?>
</body>
</html>
