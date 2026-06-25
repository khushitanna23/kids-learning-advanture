/**
 * SparkleSprout - Drawing Canvas
 */

let canvas, ctx, drawing = false, brushColor = '#2D3748', brushSize = 8;

document.addEventListener('DOMContentLoaded', () => {
    canvas = document.getElementById('drawCanvas');
    if (!canvas) return;
    ctx = canvas.getContext('2d');
    resizeCanvas();
    window.addEventListener('resize', resizeCanvas);

    ctx.fillStyle = '#FFFFFF';
    ctx.fillRect(0, 0, canvas.width, canvas.height);

    canvas.addEventListener('mousedown', startDraw);
    canvas.addEventListener('mousemove', draw);
    canvas.addEventListener('mouseup', stopDraw);
    canvas.addEventListener('mouseleave', stopDraw);
    canvas.addEventListener('touchstart', handleTouch, { passive: false });
    canvas.addEventListener('touchmove', handleTouch, { passive: false });
    canvas.addEventListener('touchend', stopDraw);

    document.querySelectorAll('.draw-color').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.draw-color').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            brushColor = btn.dataset.color;
        });
    });

    document.getElementById('brushSize')?.addEventListener('input', e => {
        brushSize = parseInt(e.target.value);
    });

    document.getElementById('clearCanvas')?.addEventListener('click', () => {
        ctx.fillStyle = '#FFFFFF';
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        playSound('click');
    });

    document.getElementById('downloadDrawing')?.addEventListener('click', () => {
        const link = document.createElement('a');
        link.download = 'sparklesprout-drawing.png';
        link.href = canvas.toDataURL('image/png');
        link.click();
        trackActivity('drawing', 'Saved Drawing');
        playSound('success');
    });
});

function resizeCanvas() {
    const rect = canvas.parentElement.getBoundingClientRect();
    const ratio = canvas.width / canvas.height;
    canvas.style.width = '100%';
    canvas.style.maxWidth = '900px';
}

function getPos(e) {
    const rect = canvas.getBoundingClientRect();
    const scaleX = canvas.width / rect.width;
    const scaleY = canvas.height / rect.height;
    return {
        x: (e.clientX - rect.left) * scaleX,
        y: (e.clientY - rect.top) * scaleY
    };
}

function startDraw(e) {
    drawing = true;
    const pos = getPos(e);
    ctx.beginPath();
    ctx.moveTo(pos.x, pos.y);
}

function draw(e) {
    if (!drawing) return;
    const pos = getPos(e);
    ctx.strokeStyle = brushColor;
    ctx.lineWidth = brushSize;
    ctx.lineCap = 'round';
    ctx.lineJoin = 'round';
    ctx.lineTo(pos.x, pos.y);
    ctx.stroke();
}

function stopDraw() { drawing = false; }

function handleTouch(e) {
    e.preventDefault();
    const touch = e.touches[0];
    const mouse = new MouseEvent(e.type === 'touchstart' ? 'mousedown' : 'mousemove', {
        clientX: touch.clientX,
        clientY: touch.clientY
    });
    canvas.dispatchEvent(mouse);
    if (e.type === 'touchend') stopDraw();
}
