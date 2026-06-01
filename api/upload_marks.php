<?php
require_once __DIR__ . '/../includes/Auth.php';
Auth::requireRole(['teacher']);
header('Content-Type: application/json');
echo json_encode([
    'status' => 'ready',
    'message' => 'Upload endpoint placeholder. Validate teacher subject ownership, parse XLSX/CSV, then upsert results.',
]);

