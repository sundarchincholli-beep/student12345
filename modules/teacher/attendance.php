<?php
require_once __DIR__ . '/../../includes/Auth.php';
Auth::requireRole(['teacher']);
$pdo = Database::connection();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Security::verifyCsrf();
    $stmt = $pdo->prepare('INSERT INTO attendance (college_id, student_id, subject_id, date, status, marked_by) VALUES (1, :student_id, :subject_id, :date, :status, :marked_by)');
    $stmt->execute(['student_id'=>$_POST['student_id'], 'subject_id'=>$_POST['subject_id'], 'date'=>$_POST['date'], 'status'=>$_POST['status'], 'marked_by'=>Auth::user()['id']]);
}
$title = 'Attendance';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="app-shell"><?php require_once __DIR__ . '/../../includes/sidebar.php'; ?><main class="main"><header class="topbar"><h1>Attendance</h1><button class="icon-btn" data-theme-toggle title="Toggle dark mode">D</button></header><form class="card" method="post"><input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>"><div class="filters"><input required type="number" name="student_id" placeholder="Student ID"><input required type="number" name="subject_id" placeholder="Subject ID"><input required type="date" name="date"><select name="status"><option value="present">Present</option><option value="absent">Absent</option><option value="late">Late</option></select></div><button>Save attendance</button></form></main></div><?php require_once __DIR__ . '/../../includes/footer.php'; ?>

