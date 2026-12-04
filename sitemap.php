<?php

use FaithGuard\Auth\Csrf;
use FaithGuard\Database\ConnectionFactory;
use FaithGuard\Repository\RoomRepository;
use FaithGuard\Seo\SiteUrls;

require_once __DIR__ . '/api/Auth/Csrf.php';
require_once __DIR__ . '/api/Database/ConnectionFactory.php';
require_once __DIR__ . '/api/Repository/RoomRepository.php';
require_once __DIR__ . '/api/Seo/SiteUrls.php';

$configuration = null;
$indexingEnabled = false;
$roomPaths = [];
try {
    $configuration = Csrf::configuration();
    Csrf::applyTransportSecurityHeaders($configuration);
    $indexingEnabled = Csrf::indexingEnabled($configuration);
    if ($indexingEnabled) {
        $rooms = (new RoomRepository(ConnectionFactory::fromConfig($configuration)))->listRooms();
        foreach ($rooms as $room) {
            $roomPaths[] = '/rooms/' . $room['slug'];
        }
    }
} catch (Throwable $exception) {
    error_log('FaithGuard could not generate the sitemap because the database is unavailable.');
    http_response_code(503);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Sitemap temporarily unavailable.';
    exit;
}

header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
if ($indexingEnabled) {
    $publicPaths = array_merge([
        '/',
        '/rooms',
        '/resources',
        '/legal/privacy',
        '/legal/cookies',
        '/legal/terms',
    ], $roomPaths);
    foreach ($publicPaths as $path) {
        $url = htmlspecialchars(SiteUrls::absolute($configuration, $path), ENT_XML1 | ENT_QUOTES, 'UTF-8');
        echo '<url><loc>' . $url . '</loc></url>';
    }
}
echo '</urlset>';
