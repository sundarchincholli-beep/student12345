<?php
require_once __DIR__ . '/../includes/Auth.php';
Auth::requireRole(['admin']);
header('Content-Type: application/json');
echo json_encode([
    'status' => 'queued',
    'message' => 'Configure a server cron job with mysqldump for encrypted scheduled backups.',
]);

