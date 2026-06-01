<?php
require_once __DIR__ . '/../../includes/Auth.php';
Auth::requireRole(['admin']);
$pdo = Database::connection();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Security::verifyCsrf();
    $stmt = $pdo->prepare('INSERT INTO subjects (college_id, department_id, semester_id, code, name, credits, has_lab) VALUES (1, :department_id, :semester_id, :code, :name, :credits, :has_lab)');
    $stmt->execute([
        'department_id' => $_POST['department_id'],
        'semester_id' => $_POST['semester_id'],
        'code' => strtoupper(trim($_POST['code'])),
        'name' => trim($_POST['name']),
        'credits' => $_POST['credits'],
        'has_lab' => isset($_POST['has_lab']) ? 1 : 0,
    ]);
}
$subjects = $pdo->query('SELECT * FROM subjects ORDER BY code LIMIT 100')->fetchAll();
$title = 'Subjects';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="app-shell"><?php require_once __DIR__ . '/../../includes/sidebar.php'; ?><main class="main">
<header class="topbar"><h1>Subjects</h1><button class="icon-btn" data-theme-toggle title="Toggle dark mode">D</button></header>
<section class="grid-2"><form class="card" method="post"><h2>Add Subject</h2><input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>"><div class="field"><label>Code</label><input required name="code"></div><div class="field"><label>Name</label><input required name="name"></div><div class="field"><label>Department ID</label><input required type="number" name="department_id" value="1"></div><div class="field"><label>Semester ID</label><input required type="number" name="semester_id" value="1"></div><div class="field"><label>Credits</label><input required type="number" name="credits" value="4"></div><label><input type="checkbox" name="has_lab"> Lab subject</label><br><br><button>Save subject</button></form>
<article class="card"><h2>Exam Types</h2><p>IA1, IA2, Assignment 1, Assignment 2, Lab Exams, and Final Exams are defined in the `exams` table.</p></article></section>
<article class="card table-wrap"><table><thead><tr><th>Code</th><th>Name</th><th>Credits</th><th>Lab</th></tr></thead><tbody><?php foreach ($subjects as $subject): ?><tr><td><?= Security::e($subject['code']) ?></td><td><?= Security::e($subject['name']) ?></td><td><?= Security::e($subject['credits']) ?></td><td><?= $subject['has_lab'] ? 'Yes' : 'No' ?></td></tr><?php endforeach; ?></tbody></table></article>
</main></div><?php require_once __DIR__ . '/../../includes/footer.php'; ?>

