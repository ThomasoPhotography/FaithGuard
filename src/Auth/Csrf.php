<?php

namespace FaithGuard\Auth;

use RuntimeException;

final class Csrf
{
    private static $configuration;

    public static function configuration(): array
    {
        if (self::$configuration === null) {
            $config = require dirname(__DIR__, 2) . '/db/config.php';
            self::$configuration = is_array($config) ? $config : [];
        }

        return self::$configuration;
    }

    public static function startSession(?array $config = null): void
    {
        $config = $config === null ? self::configuration() : $config;
        $secure = isset($config['session'])
            && is_array($config['session'])
            && isset($config['session']['cookie_secure'])
            && $config['session']['cookie_secure'] === true;

        self::applyTransportSecurityHeaders($config);

        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }
        if (headers_sent()) {
            throw new RuntimeException('Session cannot be started after response output.');
        }

        ini_set('session.use_only_cookies', '1');
        ini_set('session.use_strict_mode', '1');
        ini_set('session.cookie_httponly', '1');
        ini_set('session.cookie_samesite', 'Lax');
        ini_set('session.cookie_secure', $secure ? '1' : '0');
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'secure' => $secure,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }

    public static function applyTransportSecurityHeaders(?array $config = null): void
    {
        $config = $config === null ? self::configuration() : $config;
        $secure = isset($config['session'])
            && is_array($config['session'])
            && isset($config['session']['cookie_secure'])
            && $config['session']['cookie_secure'] === true;

        if ($secure && !headers_sent()) {
            header("Content-Security-Policy: default-src 'self'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'; object-src 'none'; script-src 'self'; style-src 'self'; img-src 'self' data:; font-src 'self'; connect-src 'self'");
            header('X-Content-Type-Options: nosniff');
            header('Referrer-Policy: strict-origin-when-cross-origin');
            header('Strict-Transport-Security: max-age=31536000');
        }
    }

    public static function token(): string
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            throw new RuntimeException('An active session is required to mint a CSRF token.');
        }
        if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    public static function verify($submittedToken): bool
    {
        if (
            session_status() !== PHP_SESSION_ACTIVE
            || !isset($_SESSION['csrf_token'])
            || !is_string($_SESSION['csrf_token'])
            || !is_string($submittedToken)
        ) {
            return false;
        }

        return hash_equals($_SESSION['csrf_token'], $submittedToken);
    }

    public static function field(): string
    {
        return '<input type="hidden" name="csrf_token" value="'
            . htmlspecialchars(self::token(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
            . '">';
    }

    public static function expireCookie(): void
    {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $params['path'],
            'domain' => $params['domain'],
            'secure' => $params['secure'],
            'httponly' => $params['httponly'],
            'samesite' => isset($params['samesite']) ? $params['samesite'] : 'Lax',
        ]);
    }
}
