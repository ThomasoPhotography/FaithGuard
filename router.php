<?php

$requestUri = isset($_SERVER['REQUEST_URI']) && is_string($_SERVER['REQUEST_URI'])
    ? $_SERVER['REQUEST_URI']
    : '/';
$requestPath = parse_url($requestUri, PHP_URL_PATH);
$path = is_string($requestPath) ? str_replace('\\', '/', rawurldecode($requestPath)) : '/';

if (preg_match('#^/(?:db|\.git|\.github)(?:/|$)#i', $path) === 1) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

$routes = [
    '/' => 'index.php',
    '/rooms' => 'index.php',
    '/auth' => 'auth.php',
    '/auth.php' => 'auth.php',
    '/resources' => 'resources.php',
    '/resources.php' => 'resources.php',
    '/quiz' => 'quiz.php',
    '/quiz.php' => 'quiz.php',
];

if (isset($routes[$path])) {
    $target = __DIR__ . DIRECTORY_SEPARATOR . $routes[$path];
    if (is_file($target)) {
        require $target;
        exit;
    }
}

if (PHP_SAPI === 'cli-server') {
    $root = realpath(__DIR__);
    $relativePath = ltrim($path, '/');
    $candidate = realpath(
        __DIR__ . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath)
    );
    $rootPrefix = $root === false ? '' : rtrim($root, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;

    if (
        $candidate !== false
        && is_file($candidate)
        && $rootPrefix !== ''
        && stripos($candidate, $rootPrefix) === 0
    ) {
        return false;
    }
}

http_response_code(404);
require __DIR__ . '/404.php';
