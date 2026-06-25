<?php
$page_title = 'Drawing';
$extra_js = 'js/drawing.js';
require_once 'includes/functions.php';
require_once 'includes/header.php';
?>

<div class="page-hero reveal">
    <span class="page-emoji">✏️</span>
    <h1>Creative Drawing Board</h1>
    <p>Paint, doodle, and save your masterpiece!</p>
    <div class="section-divider"></div>
</div>

<section class="section" style="padding-top:1rem;">
    <div class="glass-card reveal">
        <div class="draw-toolbar">
            <div class="color-picker-row" id="colorPicker">
                <button class="draw-color active" data-color="#2D3748" style="background:#2D3748" aria-label="Black"></button>
                <button class="draw-color" data-color="#FF6B6B" style="background:#FF6B6B"></button>
                <button class="draw-color" data-color="#FFB347" style="background:#FFB347"></button>
                <button class="draw-color" data-color="#FFE566" style="background:#FFE566"></button>
                <button class="draw-color" data-color="#6BCB77" style="background:#6BCB77"></button>
                <button class="draw-color" data-color="#6ECFFF" style="background:#6ECFFF"></button>
                <button class="draw-color" data-color="#FF8EC7" style="background:#FF8EC7"></button>
                <button class="draw-color" data-color="#B388FF" style="background:#B388FF"></button>
                <button class="draw-color" data-color="#FFFFFF" style="background:#FFFFFF;border:2px solid #ccc"></button>
            </div>
            <label>Brush: <input type="range" class="brush-slider" id="brushSize" min="2" max="40" value="8"></label>
            <button class="btn-secondary" id="clearCanvas">Clear 🗑️</button>
            <button class="btn-primary" id="downloadDrawing">Save Picture 💾</button>
        </div>
        <canvas id="drawCanvas" width="900" height="500"></canvas>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
