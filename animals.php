<?php
$page_title = 'Animals';
require_once 'includes/functions.php';

$animals = [
    ['Lion','🦁','Roar! The lion is king of the jungle.'],
    ['Elephant','🐘','Trumpet! Elephants have big ears and trunks.'],
    ['Monkey','🐵','Ooh ooh! Monkeys love to swing and play.'],
    ['Penguin','🐧','Waddle waddle! Penguins live where it is cold.'],
    ['Dolphin','🐬','Click click! Dolphins are smart swimmers.'],
    ['Owl','🦉','Hoot hoot! Owls come out at night.'],
    ['Rabbit','🐰','Hop hop! Rabbits love carrots.'],
    ['Frog','🐸','Ribbit! Frogs jump and live near water.'],
    ['Butterfly','🦋','Flutter flutter! Butterflies are colorful.'],
    ['Bear','🐻','Growl! Bears are big and fuzzy.'],
    ['Cat','🐱','Meow! Cats say meow.'],
    ['Dog','🐕','Woof woof! Dogs are our best friends.']
];

require_once 'includes/header.php';
?>

<div class="page-hero reveal">
    <span class="page-emoji">🐾</span>
    <h1>Animal Friends</h1>
    <p>Flip a card to meet an animal — tap again to hear its sound!</p>
    <div class="section-divider"></div>
</div>

<section class="section" style="padding-top:1rem;">
    <div class="learning-grid" style="grid-template-columns:repeat(auto-fill,minmax(160px,1fr));">
        <?php foreach ($animals as $a): ?>
        <div class="flip-card" data-type="animals" data-name="<?php echo $a[0]; ?>" data-sound="<?php echo htmlspecialchars($a[2]); ?>">
            <div class="flip-card-inner">
                <div class="flip-card-front">
                    <span class="flip-emoji">❓</span>
                    <span class="flip-name">Who am I?</span>
                </div>
                <div class="flip-card-back">
                    <span class="flip-emoji"><?php echo $a[1]; ?></span>
                    <span class="flip-name"><?php echo $a[0]; ?></span>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.flip-card').forEach(card => {
        card.addEventListener('click', () => {
            card.classList.toggle('flipped');
            playSound('click');
            if (card.classList.contains('flipped')) {
                const name = card.dataset.name;
                const sound = card.dataset.sound;
                speak(sound || `This is a ${name}`);
                trackActivity('animals', name);
            }
        });
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
