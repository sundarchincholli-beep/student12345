<?php
require_once __DIR__ . '/../includes/Auth.php';
Auth::requireRole(['admin']);
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="results.csv"');
$out = fopen('php://output', 'w');
fputcsv($out, ['USN', 'Name', 'Subject', 'Percentage', 'Grade']);
$rows = Database::connection()->query('SELECT st.usn, st.name, s.code, r.percentage, r.grade FROM results r JOIN students st ON st.id=r.student_id JOIN subjects s ON s.id=r.subject_id ORDER BY st.usn, s.code');
foreach ($rows as $row) {
    fputcsv($out, $row);
}

