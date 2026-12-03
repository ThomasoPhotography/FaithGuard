<?php

use FaithGuard\Auth\Csrf;
use FaithGuard\Auth\AuthController;

require_once __DIR__ . '/src/Auth/bootstrap.php';

$route = isset($_GET['route']) && is_string($_GET['route']) ? $_GET['route'] : '';
$method = isset($_SERVER['REQUEST_METHOD']) ? strtoupper($_SERVER['REQUEST_METHOD']) : 'GET';

try {
    Csrf::applyTransportSecurityHeaders();

    if ($route === 'logout' && $method === 'POST' && !isset($_COOKIE[session_name()])) {
        http_response_code(403);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['message' => 'The request could not be verified.']);
        exit;
    }

    Csrf::startSession();

    if ($route === 'logout' && $method === 'POST' && !Csrf::verify(isset($_POST['csrf_token']) ? $_POST['csrf_token'] : null)) {
        http_response_code(403);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['message' => 'The request could not be verified.']);
        exit;
    }

    if ($route === 'register' && $method === 'GET') {
        header('Content-Type: text/html; charset=utf-8');
        echo AuthController::registrationForm();
        exit;
    }

    $controller = faithguard_auth_controller();
    if ($route === 'register' && $method === 'POST') {
        $result = $controller->register($_POST);
    } elseif ($route === 'login' && $method === 'POST') {
        $result = $controller->login($_POST);
    } elseif ($route === 'logout' && $method === 'POST') {
        $result = $controller->logout($_POST);
    } else {
        $result = ['status' => 404, 'message' => 'Not found.'];
    }

    http_response_code($result['status']);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($result, JSON_UNESCAPED_SLASHES);
} catch (Throwable $exception) {
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['message' => 'The authentication service is temporarily unavailable.']);
}
