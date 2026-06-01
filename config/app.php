<?php
$envFile = __DIR__ . '/env.php';
$config = file_exists($envFile) ? require $envFile : require __DIR__ . '/env.example.php';
date_default_timezone_set($config['app']['timezone'] ?? 'Asia/Kolkata');

if (!($config['app']['debug'] ?? false)) {
    ini_set('display_errors', '0');
}

return $config;

