<?php
require_once __DIR__ . '/../../includes/Auth.php';
Auth::requireRole(['admin']);
$pdo = Database::connection();
$counts = [
    'Students' => $pdo->query('SELECT COUNT(*) total FROM students')->fetch()['total'] ?? 0,
    'Teachers' => $pdo->query('SELECT COUNT(*) total FROM teachers')->fetch()['total'] ?? 0,
    'Subjects' => $pdo->query('SELECT COUNT(*) total FROM subjects')->fetch()['total'] ?? 0,
    'Published Results' => $pdo->query("SELECT COUNT(*) total FROM results WHERE status = 'published'")->fetch()['total'] ?? 0,
];
$recent = $pdo->query('SELECT s.name, s.usn, r.percentage, r.grade FROM results r JOIN students s ON s.id = r.student_id ORDER BY r.updated_at DESC LIMIT 8')->fetchAll();
$title = 'Admin Dashboard';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="app-shell">
<?php require_once __DIR__ . '/../../includes/sidebar.php'; ?>
<main class="main">
    <header class="topbar"><h1>Admin Dashboard</h1><div class="toolbar"><button class="icon-btn" data-theme-toggle title="Toggle dark mode">D</button><a class="btn" href="/modules/admin/students.php">Add Student</a></div></header>
    <section class="stats">
        <?php foreach ($counts as $label => $value): ?><article class="card"><div class="metric"><?= Security::e($label) ?></div><div class="metric-value"><?= (int) $value ?></div></article><?php endforeach; ?>
    </section>
    <section class="grid-2">
        <article class="card">
            <h2>Result Analytics</h2>
            <canvas id="adminChart" height="120"></canvas>
        </article>
        <article class="card">
            <h2>Automation Center</h2>
            <p>PDF result cards, Excel export, SMS/email notifications, audit logs, database backup, topper list, and rank generation are wired from the admin modules.</p>
            <div class="toolbar"><a class="btn" href="/api/export_results.php">Export Excel</a><a class="btn" href="/api/backup.php">Backup DB</a></div>
        </article>
    </section>
    <article class="card">
        <h2>Latest Results</h2>
        <div class="table-wrap"><table><thead><tr><th>Name</th><th>USN</th><th>Percentage</th><th>Grade</th></tr></thead><tbody>
            <?php foreach ($recent as $row): ?><tr><td><?= Security::e($row['name']) ?></td><td><?= Security::e($row['usn']) ?></td><td><?= Security::e($row['percentage']) ?>%</td><td><span class="badge"><?= Security::e($row['grade']) ?></span></td></tr><?php endforeach; ?>
        </tbody></table></div>
    </article>
</main>
</div>
<script>renderPerformanceChart('adminChart', ['IA1','IA2','Assign','Lab','Final'], [68,73,81,76,84]);</script>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>

