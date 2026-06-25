<?php
$page_title = 'Numbers';
$extra_js = 'js/learning.js';
require_once 'includes/functions.php';

$numbers = [
    [1,'One','🌟'],[2,'Two','🦋'],[3,'Three','🎈'],[4,'Four','🐾'],
    [5,'Five','⭐'],[6,'Six','🌸'],[7,'Seven','🌈'],[8,'Eight','🎨'],
    [9,'Nine','🚀'],[10,'Ten','🎉']
];

require_once 'includes/header.php';
?>

<div class="page-hero reveal">
    <span class="page-emoji">🔢</span>
    <h1>Number Land</h1>
    <p>Count along and tap each number to hear it!</p>
    <div class="section-divider"></div>
</div>

<section class="section" style="padding-top:1rem;">
    <div class="learning-grid" id="numbersGrid">
        <?php foreach ($numbers as $n): ?>
        <div class="learn-card"
             data-type="numbers"
             data-name="Number <?php echo $n[0]; ?>"
             data-num="<?php echo $n[0]; ?>"
             data-word="<?php echo $n[1]; ?>">
            <span class="learn-letter" style="font-size:3rem;"><?php echo $n[0]; ?></span>
            <span class="learn-emoji"><?php echo $n[2]; ?></span>
            <span class="learn-word"><?php echo $n[1]; ?></span>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="glass-card reveal" style="margin-top:2rem;text-align:center;">
        <div id="countingVisual" style="font-size:2.5rem;letter-spacing:0.5rem;min-height:60px;">👆</div>
        <p id="numberDisplay" style="font-family:var(--font-display);font-size:1.4rem;margin-top:0.5rem;">Tap a number to count!</p>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    initLearnCards('.learn-card', (card) => {
        const num = parseInt(card.dataset.num);
        const word = card.dataset.word;
        speak(`${num}. ${word}`);
        let dots = '';
        for (let i = 0; i < num; i++) dots += card.querySelector('.learn-emoji').textContent;
        document.getElementById('countingVisual').textContent = dots;
        document.getElementById('numberDisplay').innerHTML =
            `<strong style="font-size:2rem;color:var(--orange-dark)">${num}</strong> — ${word}!`;
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
