<?php

use FaithGuard\Auth\AuthController;
use FaithGuard\Auth\Csrf;
use FaithGuard\Database\ConnectionFactory;
use FaithGuard\Repository\LoginAttemptRepository;
use FaithGuard\Repository\SessionRepository;
use FaithGuard\Repository\UserRepository;

require_once __DIR__ . '/Csrf.php';
require_once __DIR__ . '/AuthController.php';
require_once __DIR__ . '/../Database/ConnectionFactory.php';
require_once __DIR__ . '/../Repository/LoginAttemptRepository.php';
require_once __DIR__ . '/../Repository/UserRepository.php';
require_once __DIR__ . '/../Repository/SessionRepository.php';

function faithguard_auth_controller(): AuthController
{
    $config = Csrf::configuration();
    $pdo = ConnectionFactory::fromConfig($config);
    $trustedProxies = isset($config['security']['trusted_proxies'])
        && is_array($config['security']['trusted_proxies'])
        ? $config['security']['trusted_proxies']
        : [];

    return new AuthController(
        new UserRepository($pdo),
        new SessionRepository($pdo),
        new LoginAttemptRepository($pdo),
        isset($config['security']['data_key']) && is_string($config['security']['data_key'])
            ? $config['security']['data_key']
            : '',
        $trustedProxies
    );
}

function faithguard_authenticated_user_id(): ?int
{
    if (
        session_status() !== PHP_SESSION_ACTIVE
        || !isset($_SESSION['user_id'])
        || !is_numeric($_SESSION['user_id'])
    ) {
        return null;
    }

    $userId = (int) $_SESSION['user_id'];
    $pdo = ConnectionFactory::fromConfig(Csrf::configuration());
    $sessions = new SessionRepository($pdo);
    $users = new UserRepository($pdo);
    $activeUserId = $sessions->findActiveUserId(session_id());

    if ($activeUserId !== $userId || !$users->isActiveById($userId)) {
        if ($activeUserId !== null) {
            $sessions->invalidate(session_id());
        }
        $_SESSION = [];
        session_destroy();
        Csrf::expireCookie();

        return null;
    }

    return $userId;
}
