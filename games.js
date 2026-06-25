/**
 * SparkleSprout - Mini Games
 * Memory, Balloon Pop, Color Match, Puzzle
 */

const MEMORY_EMOJIS = ['🌟','🎈','🦋','🍎','🐱','🌈','🚀','⭐'];
let memoryCards = [], flipped = [], moves = 0, pairs = 0, memoryInterval;
let balloonScore = 0, balloonInterval, balloonTimer = 30;
let gmColorScore = 0, gmColorInterval, gmColorTime = 20;
let puzzleTiles = [], puzzleMoves = 0;

document.addEventListener('DOMContentLoaded', () => {
    initGameTabs();
    initMemory();
    initBalloon();
    initGmColor();
    initPuzzle();
});

function initGameTabs() {
    document.querySelectorAll('.game-tab').forEach(tab => {
        tab.addEventListener('click', () => {
            document.querySelectorAll('.game-tab').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.game-panel').forEach(p => p.classList.remove('active'));
            tab.classList.add('active');
            document.getElementById('panel-' + tab.dataset.game)?.classList.add('active');
        });
    });
}

/* ========== MEMORY GAME ========== */
function initMemory() {
    document.getElementById('memoryRestart')?.addEventListener('click', startMemory);
    startMemory();
}

function startMemory() {
    clearInterval(memoryInterval);
    moves = 0; pairs = 0; flipped = [];
    document.getElementById('memoryMoves').textContent = '0';
    document.getElementById('memoryPairs').textContent = '0';
    let sec = 0;
    document.getElementById('memoryTimer').textContent = '0';
    memoryInterval = setInterval(() => {
        sec++;
        document.getElementById('memoryTimer').textContent = sec;
    }, 1000);

    const deck = [...MEMORY_EMOJIS, ...MEMORY_EMOJIS].sort(() => Math.random() - 0.5);
    const grid = document.getElementById('memoryGrid');
    grid.innerHTML = '';
    deck.forEach((emoji, i) => {
        const card = document.createElement('div');
        card.className = 'memory-card';
        card.dataset.emoji = emoji;
        card.dataset.index = i;
        card.innerHTML = `<span class="card-back">❓</span><span class="card-front">${emoji}</span>`;
        card.addEventListener('click', () => flipMemory(card));
        grid.appendChild(card);
    });
}

function flipMemory(card) {
    if (card.classList.contains('flipped') || card.classList.contains('matched') || flipped.length >= 2) return;
    card.classList.add('flipped');
    flipped.push(card);
    playSound('click');

    if (flipped.length === 2) {
        moves++;
        document.getElementById('memoryMoves').textContent = moves;
        const [a, b] = flipped;
        if (a.dataset.emoji === b.dataset.emoji) {
            setTimeout(() => {
                a.classList.add('matched');
                b.classList.add('matched');
                pairs++;
                document.getElementById('memoryPairs').textContent = pairs;
                playSound('success');
                flipped = [];
                if (pairs === 8) {
                    clearInterval(memoryInterval);
                    showWinOverlay('Memory Master!', `You won in ${moves} moves!`);
                    trackActivity('games', 'Memory Game Win');
                }
            }, 400);
        } else {
            setTimeout(() => {
                a.classList.remove('flipped');
                b.classList.remove('flipped');
                flipped = [];
                playSound('wrong');
            }, 800);
        }
    }
}

/* ========== BALLOON POP ========== */
function initBalloon() {
    document.getElementById('balloonStart')?.addEventListener('click', startBalloon);
}

function startBalloon() {
    balloonScore = 0;
    balloonTimer = 30;
    document.getElementById('balloonScore').textContent = '0';
    document.getElementById('balloonTimer').textContent = '30';
    const field = document.getElementById('balloonField');
    field.innerHTML = '';
    clearInterval(balloonInterval);

    balloonInterval = setInterval(() => {
        balloonTimer--;
        document.getElementById('balloonTimer').textContent = balloonTimer;
        if (balloonTimer <= 0) {
            clearInterval(balloonInterval);
            showWinOverlay('Balloon Time!', `You popped ${balloonScore} balloons!`);
            trackActivity('games', 'Balloon Game');
            return;
        }
        spawnBalloon(field);
    }, 600);

    spawnBalloon(field);
}

function spawnBalloon(field) {
    const b = document.createElement('span');
    b.className = 'game-balloon';
    b.textContent = ['🎈','🎈','🎈','💫','⭐'][Math.floor(Math.random() * 5)];
    b.style.left = Math.random() * 85 + '%';
    b.style.animationDuration = (4 + Math.random() * 4) + 's';
    b.addEventListener('click', () => {
        if (b.classList.contains('popped')) return;
        b.classList.add('popped');
        balloonScore++;
        document.getElementById('balloonScore').textContent = balloonScore;
        playSound('pop');
    });
    field.appendChild(b);
    setTimeout(() => b.remove(), 8000);
}

/* ========== COLOR MATCH (games page) ========== */
const GM_COLORS = [
    { n: 'Red', h: '#FF6B6B' }, { n: 'Blue', h: '#6ECFFF' },
    { n: 'Yellow', h: '#FFE566' }, { n: 'Pink', h: '#FF8EC7' },
    { n: 'Green', h: '#6BCB77' }, { n: 'Purple', h: '#B388FF' }
];
let gmTarget = null;

function initGmColor() {
    document.getElementById('gmColorStart')?.addEventListener('click', startGmColor);
}

function startGmColor() {
    gmColorScore = 0;
    gmColorTime = 20;
    document.getElementById('gmColorScore').textContent = '0';
    clearInterval(gmColorInterval);
    gmColorInterval = setInterval(() => {
        gmColorTime--;
        document.getElementById('gmColorTimer').textContent = gmColorTime;
        if (gmColorTime <= 0) {
            clearInterval(gmColorInterval);
            showWinOverlay('Color Blitz!', `Score: ${gmColorScore}`);
        }
    }, 1000);
    gmColorRound();
}

function gmColorRound() {
    const board = document.getElementById('gmColorBoard');
    const opts = [...GM_COLORS].sort(() => Math.random() - 0.5).slice(0, 4);
    gmTarget = opts[Math.floor(Math.random() * opts.length)];
    document.getElementById('gmColorPrompt').innerHTML = `Tap: <strong style="color:${gmTarget.h}">${gmTarget.n}</strong>`;
    board.innerHTML = '';
    opts.forEach(c => {
        const box = document.createElement('div');
        box.className = 'color-box';
        box.style.background = c.h;
        box.style.minHeight = '80px';
        box.addEventListener('click', () => {
            if (c.n === gmTarget.n) {
                gmColorScore++;
                document.getElementById('gmColorScore').textContent = gmColorScore;
                playSound('success');
                gmColorRound();
            } else playSound('wrong');
        });
        board.appendChild(box);
    });
}

/* ========== SLIDING PUZZLE ========== */
function initPuzzle() {
    document.getElementById('puzzleShuffle')?.addEventListener('click', startPuzzle);
    startPuzzle();
}

function startPuzzle() {
    puzzleMoves = 0;
    document.getElementById('puzzleMoves').textContent = '0';
    puzzleTiles = [1,2,3,4,5,6,7,8,0];
    for (let i = 0; i < 80; i++) {
        const empty = puzzleTiles.indexOf(0);
        const neighbors = getPuzzleNeighbors(empty);
        const swap = neighbors[Math.floor(Math.random() * neighbors.length)];
        [puzzleTiles[empty], puzzleTiles[swap]] = [puzzleTiles[swap], puzzleTiles[empty]];
    }
    renderPuzzle();
}

function getPuzzleNeighbors(idx) {
    const r = Math.floor(idx / 3), c = idx % 3, n = [];
    if (r > 0) n.push(idx - 3);
    if (r < 2) n.push(idx + 3);
    if (c > 0) n.push(idx - 1);
    if (c < 2) n.push(idx + 1);
    return n;
}

function renderPuzzle() {
    const grid = document.getElementById('puzzleGrid');
    grid.innerHTML = '';
    const emojis = ['🌟','🎈','🦋','🍎','🐱','🌈','🚀','⭐',''];
    puzzleTiles.forEach((val, i) => {
        const tile = document.createElement('div');
        tile.className = 'puzzle-tile' + (val === 0 ? ' empty' : '');
        tile.textContent = val === 0 ? '' : emojis[val - 1];
        if (val !== 0) tile.addEventListener('click', () => movePuzzle(i));
        grid.appendChild(tile);
    });
}

function movePuzzle(idx) {
    const empty = puzzleTiles.indexOf(0);
    if (!getPuzzleNeighbors(empty).includes(idx)) return;
    [puzzleTiles[empty], puzzleTiles[idx]] = [puzzleTiles[idx], puzzleTiles[empty]];
    puzzleMoves++;
    document.getElementById('puzzleMoves').textContent = puzzleMoves;
    playSound('click');
    renderPuzzle();
    if (puzzleTiles.every((v, i) => v === (i + 1) % 9)) {
        showWinOverlay('Puzzle Pro!', `Solved in ${puzzleMoves} moves!`);
        trackActivity('games', 'Puzzle Solved');
    }
}
