<?php
$page_title = 'Games';
$extra_js = 'js/games.js';
require_once 'includes/functions.php';
require_once 'includes/header.php';
?>

<div class="page-hero reveal">
    <span class="page-emoji">🎮</span>
    <h1>Mini Games Arcade</h1>
    <p>Play, score points, and beat the timer!</p>
    <div class="section-divider"></div>
</div>

<section class="section" style="padding-top:1rem;">
    <div class="games-tabs reveal">
        <button class="game-tab active" data-game="memory">🧠 Memory</button>
        <button class="game-tab" data-game="balloon">🎈 Balloon Pop</button>
        <button class="game-tab" data-game="colormatch">🎨 Color Match</button>
        <button class="game-tab" data-game="puzzle">🧩 Puzzle</button>
    </div>

    <!-- Memory Game -->
    <div class="game-panel active" id="panel-memory">
        <div class="game-board">
            <div class="game-stats">
                <span>Moves: <span id="memoryMoves">0</span></span>
                <span>Time: <span id="memoryTimer">0</span>s</span>
                <span>Pairs: <span id="memoryPairs">0</span>/8</span>
            </div>
            <div class="memory-grid" id="memoryGrid"></div>
            <button class="btn-primary" style="display:block;margin:1.5rem auto 0;" id="memoryRestart">New Game 🔄</button>
        </div>
    </div>

    <!-- Balloon Pop -->
    <div class="game-panel" id="panel-balloon">
        <div class="game-board">
            <div class="game-stats">
                <span>Score: <span id="balloonScore">0</span></span>
                <span>Time: <span id="balloonTimer">30</span>s</span>
            </div>
            <div class="balloon-field" id="balloonField"></div>
            <button class="btn-primary" style="display:block;margin:1.5rem auto 0;" id="balloonStart">Start Game 🎈</button>
        </div>
    </div>

    <!-- Color Match (mini) -->
    <div class="game-panel" id="panel-colormatch">
        <div class="game-board" style="text-align:center;">
            <div class="game-stats">
                <span>Score: <span id="gmColorScore">0</span></span>
                <span>Time: <span id="gmColorTimer">20</span>s</span>
            </div>
            <p style="font-family:var(--font-display);font-size:1.3rem;margin-bottom:1rem;" id="gmColorPrompt">Match the color!</p>
            <div class="color-boxes" id="gmColorBoard" style="max-width:500px;margin:0 auto;"></div>
            <button class="btn-primary" style="margin-top:1rem;" id="gmColorStart">Start ⏱️</button>
        </div>
    </div>

    <!-- Puzzle -->
    <div class="game-panel" id="panel-puzzle">
        <div class="game-board" style="text-align:center;">
            <div class="game-stats">
                <span>Moves: <span id="puzzleMoves">0</span></span>
            </div>
            <div class="puzzle-grid" id="puzzleGrid"></div>
            <button class="btn-primary" style="margin-top:1rem;" id="puzzleShuffle">Shuffle 🔄</button>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
