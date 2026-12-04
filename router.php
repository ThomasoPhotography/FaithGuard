<?php

$requestUri = isset($_SERVER['REQUEST_URI']) && is_string($_SERVER['REQUEST_URI'])
    ? $_SERVER['REQUEST_URI']
    : '/';
$requestPath = parse_url($requestUri, PHP_URL_PATH);
$path = is_string($requestPath) ? rawurldecode($requestPath) : '/';
$path = str_replace('\\', '/', $path);

require_once __DIR__ . '/api/Auth/Visitor.php';

if (\FaithGuard\Auth\Visitor::isAutomated()) {
    if (\FaithGuard\Auth\Visitor::isPrivatePath($path)) {
        http_response_code(404);
        require __DIR__ . '/404.php';
        exit;
    }

    if (
        \FaithGuard\Auth\Visitor::isAuthPath($path)
        || strtoupper(isset($_SERVER['REQUEST_METHOD']) && is_string($_SERVER['REQUEST_METHOD'])
            ? $_SERVER['REQUEST_METHOD']
            : 'GET') !== 'GET'
    ) {
        http_response_code(403);
        header('Content-Type: text/plain; charset=utf-8');
        header('Cache-Control: no-store');
        echo 'Automated visitors may only access public pages using GET.';
        exit;
    }
}

if (
    strpos($path, "\0") !== false
    || preg_match('#^/(?:partials|api|db|Docs|\.git|\.github|\.claude)(?:/|$)#i', $path) === 1
    || preg_match('#(?:^|/)\.(?!well-known(?:/|$))#i', $path) === 1
    || preg_match('/\.scss\z/i', $path) === 1
) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

$routes = [
    '/' => 'index.php',
    '/rooms' => 'rooms.php',
    '/sitemap.xml' => 'sitemap.php',
    '/robots.txt' => 'robots.php',
    '/llms.txt' => 'llms.php',
    '/legal/privacy' => 'legal/privacy.php',
    '/legal/cookies' => 'legal/cookies.php',
    '/legal/cookie' => 'legal/cookies.php',
    '/legal/terms' => 'legal/terms.php',
    '/auth' => 'auth.php',
    '/resources' => 'resources.php',
    '/resources.php' => 'resources.php',
    '/quiz' => 'quiz.php',
    '/quiz.php' => 'quiz.php',
    '/admin/policies' => 'policy-editor.php',
    '/account/data' => 'account-data.php',
];

if (isset($routes[$path])) {
    $target = __DIR__ . DIRECTORY_SEPARATOR . $routes[$path];
    if (is_file($target)) {
        require $target;
        exit;
    }
}

if (preg_match('#\A/rooms/([a-z0-9-]+)\z#', $path, $roomRoute) === 1) {
    require_once __DIR__ . '/api/Auth/Csrf.php';
    require_once __DIR__ . '/api/Database/ConnectionFactory.php';
    require_once __DIR__ . '/api/Repository/RoomRepository.php';

    try {
        $configuration = \FaithGuard\Auth\Csrf::configuration();
        \FaithGuard\Auth\Csrf::applyTransportSecurityHeaders($configuration);
        $pdo = \FaithGuard\Database\ConnectionFactory::fromConfig($configuration);
        $room = (new \FaithGuard\Repository\RoomRepository($pdo))->findBySlug($roomRoute[1]);
    } catch (Throwable $exception) {
        error_log('FaithGuard could not load a room because the database is unavailable.');
        require __DIR__ . '/partials/service-unavailable.php';
        exit;
    }

    if ($room !== null) {
        $roomId = (int) $room['id'];
        if ($roomId >= 1 && $roomId <= 8) {
            $canonicalRoomSlug = $room['slug'];
            require __DIR__ . '/rooms/' . sprintf('%02d', $roomId) . '.php';
            exit;
        }
    }
}

if (preg_match('#\A/resources/([a-z0-9-]+)\z#', $path, $resourceRoute) === 1) {
    require_once __DIR__ . '/api/Auth/Csrf.php';
    require_once __DIR__ . '/api/Database/ConnectionFactory.php';
    require_once __DIR__ . '/api/Repository/ResourceRepository.php';

    try {
        $configuration = \FaithGuard\Auth\Csrf::configuration();
        \FaithGuard\Auth\Csrf::applyTransportSecurityHeaders($configuration);
        $resource = (new \FaithGuard\Repository\ResourceRepository(
            \FaithGuard\Database\ConnectionFactory::fromConfig($configuration)
        ))->findBySlug($resourceRoute[1]);
    } catch (Throwable $exception) {
        error_log('FaithGuard could not load a resource because the database is unavailable.');
        require __DIR__ . '/partials/service-unavailable.php';
        exit;
    }

    if ($resource !== null) {
        require __DIR__ . '/resource-detail.php';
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
        && preg_match('#(?:^|/)(?:partials|api|db|\.git|\.github|\.claude)(?:/|$)#i', str_replace('\\', '/', $candidate)) !== 1
        && preg_match('/\.(?:php|scss)\z/i', $candidate) !== 1
    ) {
        return false;
    }
}

http_response_code(404);
require __DIR__ . '/404.php';
