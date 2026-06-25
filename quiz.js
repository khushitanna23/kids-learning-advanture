/**
 * SparkleSprout - Interactive Quiz System
 */

let questions = [], currentQ = 0, score = 0, answered = false;

document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('startQuizBtn')?.addEventListener('click', loadQuiz);
    document.getElementById('retryQuiz')?.addEventListener('click', () => {
        document.getElementById('quizResult').style.display = 'none';
        document.getElementById('quizStart').style.display = 'block';
    });
});

async function loadQuiz() {
    try {
        const res = await fetch('api/get-questions.php');
        const data = await res.json();
        if (!data.success || !data.questions.length) {
            alert('No quiz questions available. Ask admin to add some!');
            return;
        }
        questions = data.questions;
        currentQ = 0;
        score = 0;
        document.getElementById('quizStart').style.display = 'none';
        document.getElementById('quizPlay').style.display = 'block';
        document.getElementById('quizTotal').textContent = questions.length;
        showQuestion();
    } catch (e) {
        alert('Could not load quiz. Check database connection.');
    }
}

function showQuestion() {
    answered = false;
    const q = questions[currentQ];
    document.getElementById('quizCurrent').textContent = currentQ + 1;
    document.getElementById('quizProgressBar').style.width =
        ((currentQ) / questions.length * 100) + '%';
    document.getElementById('quizQuestion').textContent = q.question;

    const opts = document.getElementById('quizOptions');
    opts.innerHTML = '';
    const letters = ['A', 'B', 'C', 'D'];
    q.options.forEach((opt, i) => {
        const btn = document.createElement('button');
        btn.className = 'quiz-option';
        btn.innerHTML = `<strong>${letters[i]}.</strong> ${opt.text}`;
        btn.dataset.key = opt.key;
        btn.addEventListener('click', () => selectAnswer(btn, opt.key, q.correct));
        opts.appendChild(btn);
    });
}

function selectAnswer(btn, selected, correct) {
    if (answered) return;
    answered = true;
    const all = document.querySelectorAll('.quiz-option');
    all.forEach(b => {
        b.style.pointerEvents = 'none';
        if (b.dataset.key === correct) b.classList.add('correct');
    });

    if (selected === correct) {
        btn.classList.add('correct');
        score++;
        playSound('success');
        speak('Correct!');
    } else {
        btn.classList.add('wrong');
        playSound('wrong');
        speak('Oops, try the next one!');
    }

    setTimeout(() => {
        currentQ++;
        if (currentQ < questions.length) showQuestion();
        else showResults();
    }, 1200);
}

function showResults() {
    document.getElementById('quizPlay').style.display = 'none';
    document.getElementById('quizResult').style.display = 'block';
    document.getElementById('quizProgressBar').style.width = '100%';

    const stars = Math.max(1, Math.round((score / questions.length) * 5));
    let starDisplay = '';
    for (let i = 0; i < stars; i++) starDisplay += '⭐';
    for (let i = stars; i < 5; i++) starDisplay += '☆';

    document.getElementById('resultStars').textContent = starDisplay;
    document.getElementById('resultScore').textContent =
        `You got ${score} out of ${questions.length} correct!`;

    playSound('success');

    fetch('api/save-quiz.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ score, total: questions.length })
    }).then(r => r.json()).then(data => {
        if (data.success) {
            document.getElementById('resultScore').textContent +=
                ` You earned ${data.stars} stars! Total: ${data.total_stars} ⭐`;
        }
    }).catch(() => {});
}
