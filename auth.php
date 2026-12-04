<?php

use FaithGuard\Auth\AuthController;
use FaithGuard\Auth\Csrf;

require_once __DIR__ . '/src/Auth/bootstrap.php';

Csrf::applyTransportSecurityHeaders();
header('X-Robots-Tag: noindex, nofollow');

$route = isset($_GET['route']) && is_string($_GET['route']) ? $_GET['route'] : '';
$method = isset($_SERVER['REQUEST_METHOD']) && is_string($_SERVER['REQUEST_METHOD'])
    ? strtoupper($_SERVER['REQUEST_METHOD'])
    : 'GET';

if (!in_array($route, ['register', 'login', 'logout'], true)) {
    http_response_code(404);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode(['message' => 'Not found.']);
    exit;
}

$allowedMethods = $route === 'register' ? ['GET', 'POST'] : ['POST'];
if (!in_array($method, $allowedMethods, true)) {
    http_response_code(405);
    header('Allow: ' . implode(', ', $allowedMethods));
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode(['message' => 'Method not allowed.']);
    exit;
}

try {
    $config = Csrf::configuration();
    Csrf::applyTransportSecurityHeaders($config);

    if (
        $route === 'logout'
        && !array_key_exists(Csrf::sessionCookieName($config), $_COOKIE)
    ) {
        http_response_code(403);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        echo json_encode(['message' => 'The request could not be verified.']);
        exit;
    }

    Csrf::startSession($config);
    header('Cache-Control: no-store');

    if ($route === 'register' && $method === 'GET') {
        header('Content-Type: text/html; charset=utf-8');
        echo AuthController::registrationForm();
        exit;
    }

    if (
        $route === 'logout'
        && !Csrf::verify(isset($_POST['csrf_token']) ? $_POST['csrf_token'] : null)
    ) {
        http_response_code(403);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['message' => 'The request could not be verified.']);
        exit;
    }
    if (
        in_array($route, ['register', 'login'], true)
        && $method === 'POST'
        && !Csrf::verify(isset($_POST['csrf_token']) ? $_POST['csrf_token'] : null)
    ) {
        http_response_code(403);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['message' => 'The request could not be verified.']);
        exit;
    }

    $controller = faithguard_auth_controller();
    if ($route === 'register') {
        $result = $controller->register($_POST);
    } elseif ($route === 'login') {
        $result = $controller->login($_POST);
    } else {
        $result = $controller->logout($_POST);
    }

    http_response_code($result['status']);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($result, JSON_UNESCAPED_SLASHES);
} catch (Throwable $exception) {
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode(['message' => 'The authentication service is temporarily unavailable.']);
}
