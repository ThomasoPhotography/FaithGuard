<?php

return [
    'web' => [
        'env' => 'development',
        'debug' => false,
        'base_url' => rtrim(getenv('FAITHGUARD_BASE_URL') ?: 'http://localhost', '/'),
        'indexing' => strtolower(trim((string) (getenv('FAITHGUARD_INDEXING') ?: 'off'))) === 'on',
        'root' => dirname(__DIR__),
        date_default_timezone_set('Europe/Brussels');,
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
        'trusted_proxies' => [],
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
