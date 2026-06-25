/**
 * SparkleSprout - Main JavaScript
 * Navigation, animations, speech, scroll effects
 */

document.addEventListener('DOMContentLoaded', () => {
    initNav();
    initFlash();
    initScrollReveal();
    initPageLoader();
});

/** Mobile navigation toggle */
function initNav() {
    const toggle = document.getElementById('navToggle');
    const links = document.getElementById('navLinks');
    if (!toggle || !links) return;

    toggle.addEventListener('click', () => {
        links.classList.toggle('open');
        toggle.classList.toggle('active');
    });

    links.querySelectorAll('a').forEach(a => {
        a.addEventListener('click', () => links.classList.remove('open'));
    });

    window.addEventListener('scroll', () => {
        const nav = document.getElementById('mainNav');
        if (nav) nav.style.boxShadow = window.scrollY > 50
            ? '0 8px 32px rgba(107, 140, 200, 0.2)'
            : '0 8px 32px rgba(107, 140, 200, 0.15)';
    });
}

/** Auto-dismiss flash alerts */
function initFlash() {
    const flash = document.getElementById('flashAlert');
    if (flash) {
        setTimeout(() => {
            flash.style.opacity = '0';
            flash.style.transform = 'translateX(-50%) translateY(-20px)';
            setTimeout(() => flash.remove(), 400);
        }, 5000);
    }
}

/** Scroll reveal animation */
function initScrollReveal() {
    const reveals = document.querySelectorAll('.reveal');
    if (!reveals.length) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });

    reveals.forEach(el => observer.observe(el));
}

/** Page loader on first visit */
function initPageLoader() {
    const loader = document.getElementById('pageLoader');
    if (!loader) return;
    setTimeout(() => loader.classList.add('hidden'), 1200);
}

/**
 * Speech synthesis for pronunciation
 * @param {string} text - Text to speak
 * @param {number} rate - Speech rate (0.5-1.2 for kids)
 */
function speak(text, rate = 0.85) {
    if (!('speechSynthesis' in window)) return;

    window.speechSynthesis.cancel();
    const utterance = new SpeechSynthesisUtterance(text);
    utterance.rate = rate;
    utterance.pitch = 1.1;
    utterance.volume = 1;

    const voices = speechSynthesis.getVoices();
    const preferred = voices.find(v =>
        v.lang.startsWith('en') && (v.name.includes('Female') || v.name.includes('Samantha') || v.name.includes('Google'))
    );
    if (preferred) utterance.voice = preferred;

    speechSynthesis.speak(utterance);
}

/** Play a simple beep sound using Web Audio API */
function playSound(type = 'pop') {
    try {
        const ctx = new (window.AudioContext || window.webkitAudioContext)();
        const osc = ctx.createOscillator();
        const gain = ctx.createGain();
        osc.connect(gain);
        gain.connect(ctx.destination);

        const freqs = { pop: 520, success: 660, wrong: 220, click: 400 };
        osc.frequency.value = freqs[type] || 440;
        osc.type = type === 'wrong' ? 'sawtooth' : 'sine';
        gain.gain.setValueAtTime(0.15, ctx.currentTime);
        gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.15);
        osc.start(ctx.currentTime);
        osc.stop(ctx.currentTime + 0.15);
    } catch (e) { /* audio not supported */ }
}

/** Show win overlay */
function showWinOverlay(title, message) {
    let overlay = document.getElementById('winOverlay');
    if (!overlay) {
        overlay = document.createElement('div');
        overlay.id = 'winOverlay';
        overlay.className = 'win-overlay';
        overlay.innerHTML = `
            <div class="win-card">
                <h2 id="winTitle"></h2>
                <div class="win-stars">⭐🌟✨</div>
                <p id="winMessage"></p>
                <button class="btn-primary" onclick="document.getElementById('winOverlay').classList.remove('show')">Yay! 🎉</button>
            </div>`;
        document.body.appendChild(overlay);
    }
    document.getElementById('winTitle').textContent = title;
    document.getElementById('winMessage').textContent = message;
    overlay.classList.add('show');
    playSound('success');
}

/** Learning card click handler */
function initLearnCards(selector, speakFn) {
    document.querySelectorAll(selector).forEach(card => {
        card.addEventListener('click', () => {
            document.querySelectorAll(selector).forEach(c => c.classList.remove('active'));
            card.classList.add('active', 'clicked');
            playSound('click');
            if (speakFn) speakFn(card);
            setTimeout(() => card.classList.remove('clicked'), 500);

            // Track activity via API if logged in
            const type = card.dataset.type;
            const name = card.dataset.name;
            if (type && name) trackActivity(type, name);
        });
    });
}

/** Track learning activity (optional, requires login) */
function trackActivity(type, name) {
    fetch('api/track-activity.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ activity_type: type, activity_name: name, stars: 1 })
    }).catch(() => {});
}

// Load voices for speech synthesis
if ('speechSynthesis' in window) {
    speechSynthesis.onvoiceschanged = () => speechSynthesis.getVoices();
}
