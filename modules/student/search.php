<?php
require_once __DIR__ . '/../../includes/Database.php';
require_once __DIR__ . '/../../includes/Security.php';
$results = [];
if (isset($_GET['usn'])) {
    $stmt = Database::connection()->prepare('SELECT st.name, st.usn, s.code, s.name subject_name, r.percentage, r.grade FROM results r JOIN students st ON st.id=r.student_id JOIN subjects s ON s.id=r.subject_id WHERE st.usn=:usn AND r.status="published"');
    $stmt->execute(['usn' => strtoupper(trim($_GET['usn']))]);
    $results = $stmt->fetchAll();
}
$title = 'Search Result';
require_once __DIR__ . '/../../includes/header.php';
?>
<main class="auth-page"><section class="auth-hero"><h1>Search Result</h1><p>Published results can be searched securely by USN.</p></section><section class="auth-card"><form><div class="field"><label>USN</label><input required name="usn" value="<?= Security::e($_GET['usn'] ?? '') ?>"></div><button>Search</button></form><?php if ($results): ?><div class="table-wrap"><table><thead><tr><th>Subject</th><th>%</th><th>Grade</th></tr></thead><tbody><?php foreach ($results as $r): ?><tr><td><?= Security::e($r['code'] . ' ' . $r['subject_name']) ?></td><td><?= Security::e($r['percentage']) ?></td><td><?= Security::e($r['grade']) ?></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?></section></main><?php require_once __DIR__ . '/../../includes/footer.php'; ?>

