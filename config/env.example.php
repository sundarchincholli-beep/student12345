<?php
return [
    'app' => [
        'name' => 'Campus Result ERP',
        'base_url' => 'http://localhost:8000',
        'timezone' => 'Asia/Kolkata',
        'debug' => true,
    ],
    'database' => [
        'host' => '127.0.0.1',
        'port' => '3306',
        'name' => 'srms',
        'user' => 'root',
        'password' => '',
        'charset' => 'utf8mb4',
    ],
    'mail' => [
        'host' => 'smtp.example.com',
        'username' => 'no-reply@example.com',
        'password' => 'change-me',
        'port' => 587,
        'from_email' => 'no-reply@example.com',
        'from_name' => 'Campus Result ERP',
    ],
    'sms' => [
        'provider' => 'fast2sms',
        'fast2sms_key' => 'change-me',
        'twilio_sid' => 'change-me',
        'twilio_token' => 'change-me',
        'twilio_from' => '+10000000000',
    ],
];

