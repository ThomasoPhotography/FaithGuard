<?php

return [
    'app' => [
        'env' => 'development',
        'debug' => false,
        'base_url' => 'http://localhost',
        'indexing' => false,
        'root' => dirname(__DIR__),
        'timezone' => 'UTC',
    ],
    'db' => [
        'host' => '127.0.0.1',
        'port' => 3306,
        'name' => 'faithguard',
        'user' => '',
        'password' => '',
        'charset' => 'utf8mb4',
    ],
    'session' => [
        'name' => 'faithguard_session',
        'lifetime' => 7200,
        'cookie_secure' => false,
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
    ],
    'consent' => [
        'cookie_name' => 'faithguard_consent',
        'days' => 7,
    ],
    'security' => [
        'data_key' => '',
    ],
    'mail' => [
        'from_email' => 'noreply@example.invalid',
        'from_name' => 'FaithGuard',
        'host' => 'mail.example.invalid',
        'port' => 587,
        'user' => '',
        'password' => '',
    ],
];
