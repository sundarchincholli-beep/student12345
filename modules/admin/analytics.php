<?php
require_once __DIR__ . '/../../includes/Auth.php';
Auth::requireRole(['admin']);
$title = 'Analytics';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="app-shell"><?php require_once __DIR__ . '/../../includes/sidebar.php'; ?><main class="main">
<header class="topbar"><h1>Analytics</h1><button class="icon-btn" data-theme-toggle title="Toggle dark mode">D</button></header>
<section class="stats"><article class="card"><div class="metric">Average CGPA</div><div class="metric-value">8.2</div></article><article class="card"><div class="metric">Pass Rate</div><div class="metric-value">91%</div></article><article class="card"><div class="metric">Attendance Risk</div><div class="metric-value">34</div></article><article class="card"><div class="metric">Toppers</div><div class="metric-value">12</div></article></section>
<section class="grid-2"><article class="card"><h2>Performance Trend</h2><canvas id="trend" height="140"></canvas></article><article class="card"><h2>AI Prediction</h2><p>Prediction combines CGPA, attendance, internal marks, subject difficulty, and recent trend. Replace the starter heuristic with a trained model API when historical data matures.</p></article></section>
</main></div><script>renderPerformanceChart('trend', ['Sem 1','Sem 2','Sem 3','Sem 4','Sem 5'], [72,76,78,83,86]);</script><?php require_once __DIR__ . '/../../includes/footer.php'; ?>

