<?php
require_once __DIR__ . '/../../includes/Auth.php';
Auth::requireRole(['teacher']);
$user = Auth::user();
$pdo = Database::connection();
$subjects = $pdo->prepare('SELECT s.* FROM teacher_subjects ts JOIN subjects s ON s.id=ts.subject_id WHERE ts.teacher_id=:id');
$subjects->execute(['id' => $user['id']]);
$assigned = $subjects->fetchAll();
$title = 'Teacher Dashboard';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="app-shell"><?php require_once __DIR__ . '/../../includes/sidebar.php'; ?><main class="main">
<header class="topbar"><h1>Teacher Dashboard</h1><div class="toolbar"><button class="icon-btn" data-theme-toggle title="Toggle dark mode">D</button><a class="btn" href="/modules/teacher/marks.php">Enter Marks</a></div></header>
<section class="stats"><article class="card"><div class="metric">Assigned Subjects</div><div class="metric-value"><?= count($assigned) ?></div></article><article class="card"><div class="metric">Pending Submissions</div><div class="metric-value">7</div></article><article class="card"><div class="metric">Attendance Updated</div><div class="metric-value">84%</div></article><article class="card"><div class="metric">Notifications Sent</div><div class="metric-value">128</div></article></section>
<article class="card table-wrap"><h2>Assigned Subjects</h2><table><thead><tr><th>Code</th><th>Subject</th><th>Credits</th><th>Lab</th></tr></thead><tbody><?php foreach ($assigned as $subject): ?><tr><td><?= Security::e($subject['code']) ?></td><td><?= Security::e($subject['name']) ?></td><td><?= Security::e($subject['credits']) ?></td><td><?= $subject['has_lab'] ? 'Yes' : 'No' ?></td></tr><?php endforeach; ?></tbody></table></article>
</main></div><?php require_once __DIR__ . '/../../includes/footer.php'; ?>

