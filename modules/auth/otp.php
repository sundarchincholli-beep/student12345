<?php
require_once __DIR__ . '/../../includes/Database.php';
require_once __DIR__ . '/../../includes/Security.php';
require_once __DIR__ . '/../../includes/Notifier.php';
require_once __DIR__ . '/../../includes/Auth.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Security::verifyCsrf();
    $action = $_POST['action'] ?? 'send';
    if ($action === 'verify') {
        $target = trim($_POST['target'] ?? '');
        $otp = trim($_POST['otp'] ?? '');
        $pdo = Database::connection();
        $stmt = $pdo->prepare('SELECT * FROM otp_verification WHERE target=:target AND verified_at IS NULL AND expires_at > NOW() ORDER BY id DESC LIMIT 1');
        $stmt->execute(['target' => $target]);
        $record = $stmt->fetch();
        if ($record && password_verify($otp, $record['otp_hash'])) {
            $student = $pdo->prepare('SELECT * FROM students WHERE (email=:target OR phone=:target) AND status="active" LIMIT 1');
            $student->execute(['target' => $target]);
            if ($row = $student->fetch()) {
                $pdo->prepare('UPDATE otp_verification SET verified_at=NOW() WHERE id=:id')->execute(['id' => $record['id']]);
                Security::startSession();
                session_regenerate_id(true);
                $_SESSION['user'] = [
                    'id' => (int) $row['id'],
                    'role' => 'student',
                    'name' => $row['name'],
                    'email' => $row['email'],
                    'college_id' => (int) $row['college_id'],
                ];
                Auth::audit('otp_login', 'students', (int) $row['id']);
                header('Location: /modules/student/dashboard.php');
                exit;
            }
        }
        $message = 'Invalid or expired OTP.';
    } else {
        $target = trim($_POST['target'] ?? '');
        $channel = $_POST['channel'] ?? 'email';
        $otp = (string) random_int(100000, 999999);
        $stmt = Database::connection()->prepare(
            'INSERT INTO otp_verification (channel, target, otp_hash, expires_at, ip_address)
             VALUES (:channel, :target, :otp_hash, DATE_ADD(NOW(), INTERVAL 10 MINUTE), :ip)'
        );
        $stmt->execute([
            'channel' => $channel,
            'target' => $target,
            'otp_hash' => password_hash($otp, PASSWORD_DEFAULT),
            'ip' => $_SERVER['REMOTE_ADDR'] ?? '',
        ]);
        if ($channel === 'email') {
            Notifier::sendEmail($target, 'Your login OTP', '<p>Your OTP is <strong>' . $otp . '</strong>. It expires in 10 minutes.</p>');
        } else {
            Notifier::sendSms($target, 'Your Campus Result ERP OTP is ' . $otp);
        }
        $message = 'OTP sent if the account exists.';
    }
}
$title = 'OTP Login';
require_once __DIR__ . '/../../includes/header.php';
?>
<main class="auth-page">
    <section class="auth-hero"><h1>OTP Verification</h1><p>Email and phone OTP login with hashed, expiring verification records.</p></section>
    <section class="auth-card">
        <h2>Send OTP</h2>
        <?php if ($message): ?><p class="badge"><?= Security::e($message) ?></p><?php endif; ?>
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">
            <input type="hidden" name="action" value="send">
            <div class="field"><label>Channel</label><select name="channel"><option value="email">Email</option><option value="phone">Phone</option></select></div>
            <div class="field"><label>Email or phone</label><input required name="target"></div>
            <button type="submit">Send OTP</button>
        </form>
        <hr>
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= Security::csrfToken() ?>">
            <input type="hidden" name="action" value="verify">
            <div class="field"><label>Email or phone</label><input required name="target"></div>
            <div class="field"><label>OTP</label><input required name="otp" inputmode="numeric" maxlength="6"></div>
            <button type="submit">Verify and login</button>
        </form>
    </section>
</main>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
