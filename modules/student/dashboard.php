<?php
require_once __DIR__ . '/../../includes/Auth.php';
require_once __DIR__ . '/../../includes/ResultService.php';
Auth::requireRole(['student']);
$user = Auth::user();
$pdo = Database::connection();
$stmt = $pdo->prepare('SELECT r.*, s.name subject_name, s.code FROM results r JOIN subjects s ON s.id=r.subject_id WHERE r.student_id=:id ORDER BY s.code');
$stmt->execute(['id' => $user['id']]);
$results = $stmt->fetchAll();
$avg = $results ? round(array_sum(array_column($results, 'percentage')) / count($results), 2) : 0;
$title = 'Student Dashboard';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="app-shell"><?php require_once __DIR__ . '/../../includes/sidebar.php'; ?><main class="main">
<header class="topbar"><h1>Student Dashboard</h1><div class="toolbar"><button class="icon-btn" data-theme-toggle title="Toggle dark mode">D</button><a class="btn" href="/modules/student/result.php">Download PDF</a></div></header>
<section class="stats"><article class="card"><div class="metric">Average</div><div class="metric-value"><?= $avg ?>%</div></article><article class="card"><div class="metric">CGPA</div><div class="metric-value"><?= round($avg / 9.5, 2) ?></div></article><article class="card"><div class="metric">Attendance</div><div class="metric-value">87%</div></article><article class="card"><div class="metric">Rank</div><div class="metric-value">14</div></article></section>
<section class="grid-2"><article class="card"><h2>Performance Chart</h2><canvas id="studentChart" height="140"></canvas></article><article class="card"><h2>AI Prediction</h2><p><?= Security::e(ResultService::prediction(round($avg / 9.5, 2), 87)) ?></p></article></section>
<article class="card table-wrap"><h2>Marks</h2><table><thead><tr><th>Subject</th><th>IA1</th><th>IA2</th><th>A1</th><th>A2</th><th>Lab</th><th>Final</th><th>Grade</th></tr></thead><tbody><?php foreach ($results as $r): ?><tr><td><?= Security::e($r['code'] . ' ' . $r['subject_name']) ?></td><td><?= Security::e($r['ia1_marks']) ?></td><td><?= Security::e($r['ia2_marks']) ?></td><td><?= Security::e($r['assignment1_marks']) ?></td><td><?= Security::e($r['assignment2_marks']) ?></td><td><?= Security::e($r['lab_marks']) ?></td><td><?= Security::e($r['final_marks']) ?></td><td><span class="badge"><?= Security::e($r['grade']) ?></span></td></tr><?php endforeach; ?></tbody></table></article>
</main></div><script>renderPerformanceChart('studentChart', <?= json_encode(array_column($results, 'code')) ?>, <?= json_encode(array_map('floatval', array_column($results, 'percentage'))) ?>);</script><?php require_once __DIR__ . '/../../includes/footer.php'; ?>

