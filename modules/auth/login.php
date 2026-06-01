<?php
require_once __DIR__ . '/../../includes/Auth.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Security::verifyCsrf();
    $role = $_POST['role'] ?? 'student';
    if (Auth::login($role, trim($_POST['email'] ?? ''), $_POST['password'] ?? '')) {
        header('Location: /modules/' . $role . '/dashboard.php');
        exit;
    }
    $error = 'Invalid login details or inactive account.';
}
$title = 'Secure Login';
require_once __DIR__ . '/../../includes/header.php';
?>
<main class="auth-page">
    <section class="auth-hero">
        <h1>Campus Result ERP</h1>
        <p>Secure result processing, attendance, analytics, notifications, and mobile-ready student result cards for modern institutions.</p>
    </section>
    <section class="auth-card" data-tabs>
        <h2>Sign in</h2>
        <?php if ($error): ?><p class="badge danger"><?= Security::e($error) ?></p><?php endif; ?>
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">
            <div class="auth-tabs">
                <button type="button" class="active" data-tab-target="password">Password</button>
                <button type="button" data-tab-target="emailotp">Email OTP</button>
                <button type="button" data-tab-target="usn">USN</button>
            </div>
            <div data-tab-panel="password">
                <div class="field">
                    <label>Role</label>
                    <select name="role">
                        <option value="admin">Admin</option>
                        <option value="teacher">Teacher</option>
                        <option value="student">Student</option>
                    </select>
                </div>
                <div class="field"><label>Email</label><input required type="email" name="email" autocomplete="email"></div>
                <div class="field"><label>Password</label><input required type="password" name="password" autocomplete="current-password"></div>
                <button type="submit">Login securely</button>
            </div>
            <div data-tab-panel="emailotp" hidden>
                <p>Use the OTP page for email or phone verification.</p>
                <a class="btn" href="/modules/auth/otp.php">Continue with OTP</a>
            </div>
            <div data-tab-panel="usn" hidden>
                <p>Students can search published results directly by USN.</p>
                <a class="btn" href="/modules/student/search.php">Search result</a>
            </div>
        </form>
    </section>
</main>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>

