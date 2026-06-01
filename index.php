<?php
require_once __DIR__ . '/includes/Security.php';
Security::startSession();
$user = $_SESSION['user'] ?? null;
if ($user) {
    header('Location: /modules/' . $user['role'] . '/dashboard.php');
    exit;
}
header('Location: /modules/auth/login.php');
exit;

