<?php
require_once __DIR__ . '/../../includes/Auth.php';
Auth::requireRole(['admin']);
$pdo = Database::connection();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Security::verifyCsrf();
    $stmt = $pdo->prepare('INSERT INTO teachers (college_id, department_id, employee_code, name, email, phone, password_hash, status) VALUES (1, :department_id, :employee_code, :name, :email, :phone, :password_hash, "active")');
    $stmt->execute([
        'department_id' => $_POST['department_id'],
        'employee_code' => trim($_POST['employee_code']),
        'name' => trim($_POST['name']),
        'email' => trim($_POST['email']),
        'phone' => trim($_POST['phone']),
        'password_hash' => Security::passwordHash($_POST['password']),
    ]);
}
$teachers = $pdo->query('SELECT t.*, d.name department FROM teachers t LEFT JOIN departments d ON d.id=t.department_id ORDER BY t.created_at DESC LIMIT 100')->fetchAll();
$title = 'Manage Teachers';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="app-shell"><?php require_once __DIR__ . '/../../includes/sidebar.php'; ?><main class="main">
<header class="topbar"><h1>Teachers</h1><button class="icon-btn" data-theme-toggle title="Toggle dark mode">D</button></header>
<section class="grid-2">
<form class="card" method="post"><h2>Add Teacher</h2><input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>"><div class="field"><label>Employee Code</label><input required name="employee_code"></div><div class="field"><label>Name</label><input required name="name"></div><div class="field"><label>Email</label><input required type="email" name="email"></div><div class="field"><label>Phone</label><input required name="phone"></div><div class="field"><label>Department ID</label><input required type="number" name="department_id" value="1"></div><div class="field"><label>Password</label><input required type="password" name="password"></div><button>Save teacher</button></form>
<article class="card"><h2>Subject Assignment</h2><p>Assign subjects using `teacher_subjects` records. The teacher dashboard automatically reads assigned subjects.</p></article>
</section>
<article class="card table-wrap"><table><thead><tr><th>Code</th><th>Name</th><th>Email</th><th>Department</th><th>Status</th></tr></thead><tbody><?php foreach ($teachers as $teacher): ?><tr><td><?= Security::e($teacher['employee_code']) ?></td><td><?= Security::e($teacher['name']) ?></td><td><?= Security::e($teacher['email']) ?></td><td><?= Security::e($teacher['department']) ?></td><td><span class="badge"><?= Security::e($teacher['status']) ?></span></td></tr><?php endforeach; ?></tbody></table></article>
</main></div><?php require_once __DIR__ . '/../../includes/footer.php'; ?>

