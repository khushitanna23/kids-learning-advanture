<?php
$page_title = 'Alphabet';
$extra_js = 'js/learning.js';
require_once 'includes/functions.php';

$alphabet = [
    ['A','Apple','🍎'],['B','Ball','⚽'],['C','Cat','🐱'],['D','Dog','🐕'],
    ['E','Elephant','🐘'],['F','Fish','🐟'],['G','Grapes','🍇'],['H','House','🏠'],
    ['I','Ice Cream','🍦'],['J','Juice','🧃'],['K','Kite','🪁'],['L','Lion','🦁'],
    ['M','Moon','🌙'],['N','Nest','🪺'],['O','Orange','🍊'],['P','Penguin','🐧'],
    ['Q','Queen','👑'],['R','Rainbow','🌈'],['S','Sun','☀️'],['T','Tree','🌳'],
    ['U','Umbrella','☂️'],['V','Violin','🎻'],['W','Whale','🐋'],['X','Xylophone','🎵'],
    ['Y','Yacht','⛵'],['Z','Zebra','🦓']
];

require_once 'includes/header.php';
?>

<div class="page-hero reveal">
    <span class="page-emoji">🔤</span>
    <h1>Alphabet Adventure</h1>
    <p>Tap a letter to hear it and learn a fun word!</p>
    <div class="section-divider"></div>
</div>

<section class="section" style="padding-top:1rem;">
    <div class="learning-grid" id="alphabetGrid">
        <?php foreach ($alphabet as $item): ?>
        <div class="learn-card"
             data-type="alphabet"
             data-name="Letter <?php echo $item[0]; ?>"
             data-letter="<?php echo $item[0]; ?>"
             data-word="<?php echo $item[1]; ?>">
            <span class="learn-letter"><?php echo $item[0]; ?></span>
            <span class="learn-emoji"><?php echo $item[2]; ?></span>
            <span class="learn-word"><?php echo $item[1]; ?></span>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="glass-card reveal" style="margin-top:2rem;text-align:center;">
        <p id="letterDisplay" style="font-family:var(--font-display);font-size:1.5rem;">
            👆 Pick a letter above!
        </p>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    initLearnCards('.learn-card', (card) => {
        const letter = card.dataset.letter;
        const word = card.dataset.word;
        speak(`${letter}. ${letter} is for ${word}`);
        document.getElementById('letterDisplay').innerHTML =
            `<span style="font-size:3rem">${card.querySelector('.learn-emoji').textContent}</span><br>
             <strong style="font-size:2rem;color:var(--purple-dark)">${letter}</strong> is for <strong>${word}</strong>`;
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
