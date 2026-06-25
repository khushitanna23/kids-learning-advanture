<?php
$page_title = 'Colors';
$extra_js = 'js/colors-game.js';
require_once 'includes/functions.php';
require_once 'includes/header.php';
?>

<div class="page-hero reveal">
    <span class="page-emoji">🎨</span>
    <h1>Color Magic</h1>
    <p>Learn colors, then play the matching game!</p>
    <div class="section-divider"></div>
</div>

<section class="section" style="padding-top:1rem;">
    <div class="section-header reveal">
        <h2>Learn the Colors</h2>
        <p>Tap each box to hear its color name</p>
    </div>
    <div class="color-boxes reveal" id="colorLearn">
        <?php
        $colors = [
            ['Red','#FF6B6B'],['Orange','#FFB347'],['Yellow','#FFE566'],
            ['Green','#6BCB77'],['Sky Blue','#6ECFFF'],['Pink','#FF8EC7'],
            ['Purple','#B388FF'],['Brown','#C4A484'],['White','#FFFFFF','#2D3748'],
            ['Black','#2D3748']
        ];
        foreach ($colors as $c):
            $textColor = ($c[0] === 'White') ? '#2D3748' : '#FFFFFF';
        ?>
        <div class="color-box"
             style="background:<?php echo $c[1]; ?>;color:<?php echo $c[2] ?? $textColor; ?>;"
             data-color="<?php echo $c[0]; ?>"
             data-hex="<?php echo $c[1]; ?>">
            <?php echo $c[0]; ?>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="color-game-area glass-card reveal" id="colorGame">
        <h2 style="font-family:var(--font-display);margin-bottom:1rem;">🎯 Color Match Game</h2>
        <p class="color-prompt" id="colorPrompt">Find the color: <strong id="targetColor">Red</strong></p>
        <p class="color-score">Score: <span id="colorScore">0</span> | ⭐ <span id="colorStars">0</span></p>
        <div class="color-boxes" id="colorGameBoard" style="max-width:600px;margin:0 auto;"></div>
        <button class="btn-primary" style="margin-top:1.5rem;" id="newColorRound">New Round 🔄</button>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
