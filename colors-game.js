/**
 * SparkleSprout - Color learning & matching game
 */

const COLOR_DATA = [
    { name: 'Red', hex: '#FF6B6B' },
    { name: 'Orange', hex: '#FFB347' },
    { name: 'Yellow', hex: '#FFE566' },
    { name: 'Green', hex: '#6BCB77' },
    { name: 'Sky Blue', hex: '#6ECFFF' },
    { name: 'Pink', hex: '#FF8EC7' },
    { name: 'Purple', hex: '#B388FF' }
];

let colorScore = 0;
let colorStars = 0;
let currentTarget = null;

document.addEventListener('DOMContentLoaded', () => {
    // Learn mode - tap to speak
    document.querySelectorAll('#colorLearn .color-box').forEach(box => {
        box.addEventListener('click', () => {
            const color = box.dataset.color;
            speak(color);
            playSound('click');
            box.style.transform = 'scale(1.15) rotate(5deg)';
            setTimeout(() => box.style.transform = '', 300);
            trackActivity('colors', color);
        });
    });

    initColorGame();
    document.getElementById('newColorRound')?.addEventListener('click', newColorRound);
});

function initColorGame() {
    newColorRound();
}

function newColorRound() {
    const board = document.getElementById('colorGameBoard');
    if (!board) return;

    const shuffled = [...COLOR_DATA].sort(() => Math.random() - 0.5).slice(0, 6);
    currentTarget = shuffled[Math.floor(Math.random() * shuffled.length)];

    document.getElementById('targetColor').textContent = currentTarget.name;
    speak(`Find ${currentTarget.name}`);

    board.innerHTML = '';
    shuffled.forEach(c => {
        const box = document.createElement('div');
        box.className = 'color-box';
        box.style.background = c.hex;
        box.textContent = '?';
        box.dataset.name = c.name;
        box.addEventListener('click', () => checkColor(c.name, box));
        board.appendChild(box);
    });
}

function checkColor(name, box) {
    if (name === currentTarget.name) {
        colorScore++;
        colorStars++;
        box.textContent = '✓';
        box.style.borderColor = '#48BB78';
        playSound('success');
        speak('Correct! Great job!');
        document.getElementById('colorScore').textContent = colorScore;
        document.getElementById('colorStars').textContent = colorStars;
        trackActivity('colors', 'Color Match Win');
        setTimeout(newColorRound, 800);
        if (colorScore % 5 === 0) showWinOverlay('Color Star!', 'You matched 5 colors!');
    } else {
        playSound('wrong');
        box.style.animation = 'shake 0.5s ease';
        speak('Try again!');
        setTimeout(() => box.style.animation = '', 500);
    }
}
