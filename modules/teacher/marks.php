<?php
require_once __DIR__ . '/../../includes/Auth.php';
require_once __DIR__ . '/../../includes/ResultService.php';
require_once __DIR__ . '/../../includes/Notifier.php';
Auth::requireRole(['teacher']);
$pdo = Database::connection();
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Security::verifyCsrf();
    $marks = [
        'ia1_marks' => (float) $_POST['ia1_marks'],
        'ia2_marks' => (float) $_POST['ia2_marks'],
        'assignment1_marks' => (float) $_POST['assignment1_marks'],
        'assignment2_marks' => (float) $_POST['assignment2_marks'],
        'lab_marks' => (float) $_POST['lab_marks'],
        'final_marks' => (float) $_POST['final_marks'],
    ];
    $percentage = ResultService::percentage($marks);
    $grade = ResultService::grade($percentage);
    $stmt = $pdo->prepare('INSERT INTO results (college_id, academic_year_id, student_id, subject_id, ia1_marks, ia2_marks, assignment1_marks, assignment2_marks, lab_marks, final_marks, percentage, grade, status, remarks)
        VALUES (1, :academic_year_id, :student_id, :subject_id, :ia1_marks, :ia2_marks, :assignment1_marks, :assignment2_marks, :lab_marks, :final_marks, :percentage, :grade, :status, :remarks)
        ON DUPLICATE KEY UPDATE ia1_marks=VALUES(ia1_marks), ia2_marks=VALUES(ia2_marks), assignment1_marks=VALUES(assignment1_marks), assignment2_marks=VALUES(assignment2_marks), lab_marks=VALUES(lab_marks), final_marks=VALUES(final_marks), percentage=VALUES(percentage), grade=VALUES(grade), status=VALUES(status), remarks=VALUES(remarks)');
    $stmt->execute(array_merge($marks, [
        'academic_year_id' => $_POST['academic_year_id'],
        'student_id' => $_POST['student_id'],
        'subject_id' => $_POST['subject_id'],
        'percentage' => $percentage,
        'grade' => $grade,
        'status' => $_POST['status'],
        'remarks' => trim($_POST['remarks']),
    ]));
    $student = $pdo->prepare('SELECT email, phone, name FROM students WHERE id=:id');
    $student->execute(['id' => $_POST['student_id']]);
    if ($row = $student->fetch()) {
        Notifier::sendEmail($row['email'], 'Result updated', '<p>Your marks have been updated. Grade: <strong>' . $grade . '</strong></p>');
        Notifier::sendSms($row['phone'], 'Your result has been updated. Grade: ' . $grade);
    }
    $message = 'Marks saved and notification triggered.';
}
$title = 'Enter Marks';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="app-shell"><?php require_once __DIR__ . '/../../includes/sidebar.php'; ?><main class="main">
<header class="topbar"><h1>Marks Entry</h1><button class="icon-btn" data-theme-toggle title="Toggle dark mode">D</button></header>
<?php if ($message): ?><p class="badge"><?= Security::e($message) ?></p><?php endif; ?>
<form class="card" method="post"><input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">
<div class="filters"><input required type="number" name="student_id" placeholder="Student ID"><input required type="number" name="subject_id" placeholder="Subject ID"><input required type="number" name="academic_year_id" value="1"><select name="status"><option value="draft">Draft</option><option value="submitted">Submitted</option><option value="published">Published</option></select></div>
<div class="filters"><input required type="number" step=".01" name="ia1_marks" placeholder="IA1 /20"><input required type="number" step=".01" name="ia2_marks" placeholder="IA2 /20"><input required type="number" step=".01" name="assignment1_marks" placeholder="Assignment 1 /10"><input required type="number" step=".01" name="assignment2_marks" placeholder="Assignment 2 /10"></div>
<div class="filters"><input required type="number" step=".01" name="lab_marks" placeholder="Lab /40"><input required type="number" step=".01" name="final_marks" placeholder="Final /100"><input name="remarks" placeholder="Student remarks"><button>Save marks</button></div>
</form>
<article class="card"><h2>Excel Upload</h2><p>Use `/api/upload_marks.php` to process CSV/XLSX uploads and validate subject ownership before import.</p></article>
</main></div><?php require_once __DIR__ . '/../../includes/footer.php'; ?>

