<?php

namespace FaithGuard\Auth;

use RuntimeException;

require_once __DIR__ . '/Visitor.php';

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

    public static function sessionCookieName(?array $config = null): string
    {
        $config = $config === null ? self::configuration() : $config;
        $sessionConfig = isset($config['session']) && is_array($config['session'])
            ? $config['session']
            : [];
        $sessionName = isset($sessionConfig['name']) && is_string($sessionConfig['name'])
            ? $sessionConfig['name']
            : '';

        return $sessionName !== '' && preg_match('/\A[A-Za-z0-9_,-]{1,128}\z/', $sessionName) === 1
            ? $sessionName
            : session_name();
    }

    public static function startSession(?array $config = null): void
    {
        $config = $config === null ? self::configuration() : $config;
        self::applyTransportSecurityHeaders($config);

        if (Visitor::isAutomated()) {
            return;
        }

        $sessionConfig = isset($config['session']) && is_array($config['session'])
            ? $config['session']
            : [];
        $secure = self::secureCookiesEnabled($config);
        $sessionName = self::sessionCookieName($config);
        $lifetime = isset($sessionConfig['lifetime']) && is_int($sessionConfig['lifetime'])
            ? max(0, $sessionConfig['lifetime'])
            : 0;
        $sameSite = isset($sessionConfig['cookie_samesite']) && is_string($sessionConfig['cookie_samesite'])
            ? ucfirst(strtolower($sessionConfig['cookie_samesite']))
            : 'Lax';
        if (!in_array($sameSite, ['Lax', 'Strict', 'None'], true)) {
            $sameSite = 'Lax';
        }

        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }
        if (headers_sent()) {
            throw new RuntimeException('Session cannot be started after response output.');
        }

        if ($sessionName !== '') {
            session_name($sessionName);
        }
        ini_set('session.use_only_cookies', '1');
        ini_set('session.use_strict_mode', '1');
        ini_set('session.cookie_httponly', '1');
        ini_set('session.cookie_samesite', $sameSite);
        ini_set('session.cookie_secure', $secure ? '1' : '0');
        session_set_cookie_params([
            'lifetime' => $lifetime,
            'path' => '/',
            'secure' => $secure,
            'httponly' => true,
            'samesite' => $sameSite,
        ]);
        if (!session_start()) {
            throw new RuntimeException('The session could not be started.');
        }
    }

    public static function applyTransportSecurityHeaders(?array $config = null): void
    {
        $config = $config === null ? self::configuration() : $config;
        $sessionConfig = isset($config['session']) && is_array($config['session'])
            ? $config['session']
            : [];
        $secure = self::secureCookiesEnabled($config);

        if (!headers_sent()) {
            header("Content-Security-Policy: default-src 'self'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'; object-src 'none'; img-src 'self' data:; style-src 'self'; script-src 'self'; font-src 'self'; connect-src 'self'");
            header('X-Content-Type-Options: nosniff');
            header('Referrer-Policy: strict-origin-when-cross-origin');
            header('X-Frame-Options: DENY');
            header('Permissions-Policy: accelerometer=(), camera=(), geolocation=(), gyroscope=(), microphone=(), payment=(), usb=()');
            header('Cache-Control: no-store, private');
            if (!self::indexingEnabled($config)) {
                header('X-Robots-Tag: noindex, nofollow');
            }
            if ($secure) {
                header('Strict-Transport-Security: max-age=31536000');
            }
        }
    }

    public static function indexingEnabled(?array $config = null): bool
    {
        $environmentValue = getenv('FAITHGUARD_INDEXING');
        if (is_string($environmentValue)) {
            $environmentValue = strtolower(trim($environmentValue));
            if ($environmentValue === 'on') {
                return true;
            }
            if ($environmentValue === 'off') {
                return false;
            }
        }

        $config = $config === null ? self::configuration() : $config;
        return isset($config['app'])
            && is_array($config['app'])
            && isset($config['app']['indexing'])
            && $config['app']['indexing'] === true;
    }

    public static function token(): string
    {
        if (Visitor::isAutomated()) {
            throw new RuntimeException('Automated visitors do not receive CSRF tokens.');
        }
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
            Visitor::isAutomated()
            || session_status() !== PHP_SESSION_ACTIVE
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

    public static function secureCookiesEnabled(?array $config = null): bool
    {
        $config = $config === null ? self::configuration() : $config;
        $sessionConfig = isset($config['session']) && is_array($config['session'])
            ? $config['session']
            : [];
        $environment = isset($config['app']['env']) && is_string($config['app']['env'])
            ? strtolower($config['app']['env'])
            : '';

        return $environment === 'production'
            || (isset($sessionConfig['cookie_secure']) && $sessionConfig['cookie_secure'] === true);
    }
}
