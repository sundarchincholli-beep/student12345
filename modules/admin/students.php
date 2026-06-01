<?php
require_once __DIR__ . '/../../includes/Auth.php';
Auth::requireRole(['admin']);
$pdo = Database::connection();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Security::verifyCsrf();
    $stmt = $pdo->prepare('INSERT INTO students (college_id, department_id, semester_id, usn, name, email, phone, password_hash, status) VALUES (1, :department_id, :semester_id, :usn, :name, :email, :phone, :password_hash, "active")');
    $stmt->execute([
        'department_id' => $_POST['department_id'],
        'semester_id' => $_POST['semester_id'],
        'usn' => strtoupper(trim($_POST['usn'])),
        'name' => trim($_POST['name']),
        'email' => trim($_POST['email']),
        'phone' => trim($_POST['phone']),
        'password_hash' => Security::passwordHash($_POST['password']),
    ]);
    Auth::audit('create', 'students', (int) $pdo->lastInsertId());
}
$students = $pdo->query('SELECT s.*, d.name department, sem.name semester FROM students s LEFT JOIN departments d ON d.id=s.department_id LEFT JOIN semesters sem ON sem.id=s.semester_id ORDER BY s.created_at DESC LIMIT 100')->fetchAll();
$title = 'Manage Students';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="app-shell">
<?php require_once __DIR__ . '/../../includes/sidebar.php'; ?>
<main class="main">
    <header class="topbar"><h1>Students</h1><div class="toolbar"><button class="icon-btn" data-theme-toggle title="Toggle dark mode">D</button></div></header>
    <section class="grid-2">
        <form class="card" method="post">
            <h2>Add Student</h2>
            <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">
            <div class="field"><label>USN</label><input required name="usn"></div>
            <div class="field"><label>Name</label><input required name="name"></div>
            <div class="field"><label>Email</label><input required type="email" name="email"></div>
            <div class="field"><label>Phone</label><input required name="phone"></div>
            <div class="field"><label>Department ID</label><input required type="number" name="department_id" value="1"></div>
            <div class="field"><label>Semester ID</label><input required type="number" name="semester_id" value="1"></div>
            <div class="field"><label>Temporary Password</label><input required type="password" name="password"></div>
            <button type="submit">Save student</button>
        </form>
        <article class="card">
            <h2>Search</h2>
            <input data-filter-table="#studentsTable" placeholder="Search by name, USN, email, department">
        </article>
    </section>
    <article class="card table-wrap">
        <table id="studentsTable"><thead><tr><th>USN</th><th>Name</th><th>Email</th><th>Department</th><th>Semester</th><th>Status</th></tr></thead><tbody>
            <?php foreach ($students as $student): ?><tr><td><?= Security::e($student['usn']) ?></td><td><?= Security::e($student['name']) ?></td><td><?= Security::e($student['email']) ?></td><td><?= Security::e($student['department']) ?></td><td><?= Security::e($student['semester']) ?></td><td><span class="badge"><?= Security::e($student['status']) ?></span></td></tr><?php endforeach; ?>
        </tbody></table>
    </article>
</main>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>

