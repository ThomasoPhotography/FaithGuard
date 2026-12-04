<?php

$requestUri = isset($_SERVER['REQUEST_URI']) && is_string($_SERVER['REQUEST_URI'])
    ? $_SERVER['REQUEST_URI']
    : '/';
$requestPath = parse_url($requestUri, PHP_URL_PATH);
$path = is_string($requestPath) ? rawurldecode($requestPath) : '/';
$path = str_replace('\\', '/', $path);

if (
    strpos($path, "\0") !== false
    || preg_match('#^/(?:db|\.git|\.github)(?:/|$)#i', $path) === 1
) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

$routes = [
    '/' => 'index.php',
    '/rooms' => 'rooms.php',
    '/sitemap.xml' => 'sitemap.php',
    '/sitemap.php' => 'sitemap.php',
    '/robots.txt' => 'robots.php',
    '/robots.php' => 'robots.php',
    '/llms.txt' => 'llms.php',
    '/llms.php' => 'llms.php',
    '/legal/privacy' => 'legal/privacy.php',
    '/legal/privacy.php' => 'legal/privacy.php',
    '/legal/cookies' => 'legal/cookies.php',
    '/legal/cookie' => 'legal/cookies.php',
    '/legal/cookie.php' => 'legal/cookies.php',
    '/legal/cookies.php' => 'legal/cookies.php',
    '/legal/terms' => 'legal/terms.php',
    '/legal/terms.php' => 'legal/terms.php',
    '/auth' => 'auth.php',
    '/auth.php' => 'auth.php',
    '/resources' => 'resources.php',
    '/resources.php' => 'resources.php',
    '/quiz' => 'quiz.php',
    '/quiz.php' => 'quiz.php',
    '/rooms/01' => 'rooms/01.php',
    '/rooms/01.php' => 'rooms/01.php',
    '/rooms/02' => 'rooms/02.php',
    '/rooms/02.php' => 'rooms/02.php',
    '/rooms/03' => 'rooms/03.php',
    '/rooms/03.php' => 'rooms/03.php',
    '/rooms/04' => 'rooms/04.php',
    '/rooms/04.php' => 'rooms/04.php',
    '/rooms/05' => 'rooms/05.php',
    '/rooms/05.php' => 'rooms/05.php',
    '/rooms/06' => 'rooms/06.php',
    '/rooms/06.php' => 'rooms/06.php',
    '/rooms/07' => 'rooms/07.php',
    '/rooms/07.php' => 'rooms/07.php',
    '/rooms/08' => 'rooms/08.php',
    '/rooms/08.php' => 'rooms/08.php',
    '/admin/policies' => 'policy-editor.php',
    '/admin/policies.php' => 'policy-editor.php',
    '/account/data' => 'account-data.php',
    '/account/data.php' => 'account-data.php',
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
        && preg_match('#(?:^|/)(?:db|\.git|\.github)(?:/|$)#i', str_replace('\\', '/', $candidate)) !== 1
    ) {
        return false;
    }
}

http_response_code(404);
require __DIR__ . '/404.php';
