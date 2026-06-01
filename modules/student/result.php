<?php
require_once __DIR__ . '/../../includes/Auth.php';
Auth::requireRole(['student']);
$user = Auth::user();
$pdo = Database::connection();
$stmt = $pdo->prepare('SELECT r.*, s.name subject_name, s.code FROM results r JOIN subjects s ON s.id=r.subject_id WHERE r.student_id=:id AND r.status IN ("submitted","published") ORDER BY s.code');
$stmt->execute(['id' => $user['id']]);
$results = $stmt->fetchAll();
$title = 'Result Card';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="app-shell"><?php require_once __DIR__ . '/../../includes/sidebar.php'; ?><main class="main"><header class="topbar"><h1>Result Card</h1><div class="toolbar"><button onclick="window.print()">Print PDF</button><button class="icon-btn" data-theme-toggle title="Toggle dark mode">D</button></div></header><section class="result-card"><div class="result-head"><div><h2><?= Security::e($user['name']) ?></h2><p><?= Security::e($user['email']) ?></p></div><div class="qr" title="QR verification placeholder"></div></div><div class="table-wrap"><table><thead><tr><th>Subject</th><th>Internal</th><th>Lab</th><th>Final</th><th>%</th><th>Grade</th></tr></thead><tbody><?php foreach ($results as $r): ?><tr><td><?= Security::e($r['code'] . ' - ' . $r['subject_name']) ?></td><td><?= Security::e($r['ia1_marks'] + $r['ia2_marks'] + $r['assignment1_marks'] + $r['assignment2_marks']) ?></td><td><?= Security::e($r['lab_marks']) ?></td><td><?= Security::e($r['final_marks']) ?></td><td><?= Security::e($r['percentage']) ?></td><td><?= Security::e($r['grade']) ?></td></tr><?php endforeach; ?></tbody></table></div></section></main></div><?php require_once __DIR__ . '/../../includes/footer.php'; ?>

