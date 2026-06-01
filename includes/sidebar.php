<?php
$user = Auth::user();
$role = $user['role'] ?? 'student';
$links = [
    'admin' => [
        ['Dashboard', '/modules/admin/dashboard.php', 'grid'],
        ['Students', '/modules/admin/students.php', 'users'],
        ['Teachers', '/modules/admin/teachers.php', 'briefcase'],
        ['Subjects', '/modules/admin/subjects.php', 'book'],
        ['Analytics', '/modules/admin/analytics.php', 'chart'],
    ],
    'teacher' => [
        ['Dashboard', '/modules/teacher/dashboard.php', 'grid'],
        ['Marks', '/modules/teacher/marks.php', 'edit'],
        ['Attendance', '/modules/teacher/attendance.php', 'calendar'],
    ],
    'student' => [
        ['Dashboard', '/modules/student/dashboard.php', 'grid'],
        ['Result Card', '/modules/student/result.php', 'award'],
        ['Profile', '/modules/student/profile.php', 'user'],
    ],
];
?>
<aside class="sidebar">
    <div class="brand">
        <span class="brand-mark">CR</span>
        <span>Campus Result</span>
    </div>
    <nav>
        <?php foreach ($links[$role] as $link): ?>
            <a href="<?= Security::e($link[1]) ?>"><span data-icon="<?= Security::e($link[2]) ?>"></span><?= Security::e($link[0]) ?></a>
        <?php endforeach; ?>
    </nav>
    <a class="logout" href="/modules/auth/logout.php">Logout</a>
</aside>

