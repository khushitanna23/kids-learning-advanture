<?php
$page_title = 'Home';
require_once 'includes/functions.php';
require_once 'includes/header.php';
?>

<div class="page-loader" id="pageLoader">
    <span class="loader-sprout">🌱</span>
    <span class="loader-text">Growing your adventure...</span>
</div>

<section class="hero">
    <div class="hero-inner">
        <div class="hero-text reveal">
            <div class="hero-badges">
                <span class="hero-badge">🎨 Creative Learning</span>
                <span class="hero-badge">⭐ Earn Stars</span>
                <span class="hero-badge">🎮 Fun Games</span>
            </div>
            <h1>Fun Learning For Kids</h1>
            <p>Hop into a magical world of letters, numbers, animals, colors, and games — made just for curious explorers ages 3 to 10!</p>
            <div style="display:flex;gap:1rem;flex-wrap:wrap;">
                <a href="alphabet.php" class="btn-primary">
                    <span>Start Learning</span>
                    <span>🚀</span>
                </a>
                <?php if (!is_logged_in()): ?>
                <a href="signup.php" class="btn-secondary">Join Free ✨</a>
                <?php else: ?>
                <a href="rewards.php" class="btn-secondary">My Stars ⭐</a>
                <?php endif; ?>
            </div>
        </div>
        <div class="hero-visual reveal">
            <div class="hero-orbit" aria-hidden="true">
                <span class="orbit-item" style="top:10%;left:50%;">📚</span>
                <span class="orbit-item" style="top:50%;left:10%;">🔢</span>
                <span class="orbit-item" style="top:80%;left:60%;">🦋</span>
                <span class="orbit-item" style="top:30%;left:80%;">🎨</span>
            </div>
            <div class="hero-mascot">
                <!-- Original SVG mascot: Sprout the friendly star creature -->
                <svg class="mascot-svg" viewBox="0 0 400 400" xmlns="http://www.w3.org/2000/svg" aria-label="SparkleSprout mascot">
                    <defs>
                        <linearGradient id="bodyGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" style="stop-color:#FFE566"/>
                            <stop offset="50%" style="stop-color:#FFB347"/>
                            <stop offset="100%" style="stop-color:#FF8EC7"/>
                        </linearGradient>
                        <linearGradient id="leafGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" style="stop-color:#6ECFFF"/>
                            <stop offset="100%" style="stop-color:#4AB8F0"/>
                        </linearGradient>
                    </defs>
                    <ellipse cx="200" cy="280" rx="120" ry="30" fill="#B388FF" opacity="0.2"/>
                    <path d="M200 80 L220 140 L280 150 L235 195 L250 260 L200 225 L150 260 L165 195 L120 150 L180 140 Z" fill="url(#bodyGrad)" stroke="#fff" stroke-width="4"/>
                    <circle cx="175" cy="175" r="18" fill="#2D3748"/>
                    <circle cx="225" cy="175" r="18" fill="#2D3748"/>
                    <circle cx="180" cy="170" r="6" fill="#fff"/>
                    <circle cx="230" cy="170" r="6" fill="#fff"/>
                    <path d="M175 210 Q200 235 225 210" fill="none" stroke="#2D3748" stroke-width="4" stroke-linecap="round"/>
                    <ellipse cx="160" cy="195" rx="15" ry="10" fill="#FF8EC7" opacity="0.5"/>
                    <ellipse cx="240" cy="195" rx="15" ry="10" fill="#FF8EC7" opacity="0.5"/>
                    <path d="M200 60 Q190 30 200 20 Q210 30 200 60" fill="url(#leafGrad)" stroke="#fff" stroke-width="3"/>
                    <path d="M185 55 Q170 25 185 15 Q195 35 185 55" fill="#6ECFFF" stroke="#fff" stroke-width="2"/>
                    <path d="M215 55 Q230 25 215 15 Q205 35 215 55" fill="#6ECFFF" stroke="#fff" stroke-width="2"/>
                    <text x="200" y="320" text-anchor="middle" font-family="Fredoka,sans-serif" font-size="22" fill="#9575FF" font-weight="700">Hi, Explorer!</text>
                </svg>
            </div>
        </div>
    </div>
</section>

<section class="section" id="explore">
    <div class="section-header reveal">
        <h2>Explore Our Learning World</h2>
        <p>Tap any adventure to begin your journey!</p>
        <div class="section-divider"></div>
    </div>
    <div class="features-grid">
        <a href="alphabet.php" class="feature-card reveal">
            <span class="feature-icon">🔤</span>
            <h3>Alphabet ABC</h3>
            <p>Learn letters with yummy words and sounds</p>
        </a>
        <a href="numbers.php" class="feature-card reveal">
            <span class="feature-icon">🔢</span>
            <h3>Number Land</h3>
            <p>Count, click, and hear every number</p>
        </a>
        <a href="animals.php" class="feature-card reveal">
            <span class="feature-icon">🐾</span>
            <h3>Animal Friends</h3>
            <p>Flip cards and hear animal sounds</p>
        </a>
        <a href="colors.php" class="feature-card reveal">
            <span class="feature-icon">🎨</span>
            <h3>Color Magic</h3>
            <p>Play the color matching game</p>
        </a>
        <a href="games.php" class="feature-card reveal">
            <span class="feature-icon">🎮</span>
            <h3>Mini Games</h3>
            <p>Memory, balloons, puzzles & more</p>
        </a>
        <a href="quiz.php" class="feature-card reveal">
            <span class="feature-icon">🧠</span>
            <h3>Brain Quiz</h3>
            <p>Answer questions and earn stars</p>
        </a>
        <a href="drawing.php" class="feature-card reveal">
            <span class="feature-icon">✏️</span>
            <h3>Draw & Create</h3>
            <p>Paint your own masterpiece</p>
        </a>
        <a href="rewards.php" class="feature-card reveal">
            <span class="feature-icon">🏆</span>
            <h3>Star Rewards</h3>
            <p>Collect badges and track progress</p>
        </a>
    </div>
</section>

<section class="section" style="padding-top:0;">
    <div class="glass-card reveal" style="text-align:center;max-width:700px;margin:0 auto;">
        <h2 style="font-family:var(--font-display);font-size:1.8rem;margin-bottom:0.75rem;">Ready for an adventure? 🌈</h2>
        <p style="color:var(--text-light);margin-bottom:1.5rem;">Parents can track progress, kids earn stars, and everyone has fun learning together.</p>
        <a href="signup.php" class="btn-primary">Create Free Account</a>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
