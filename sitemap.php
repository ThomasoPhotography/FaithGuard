<?php

use FaithGuard\Auth\Csrf;
use FaithGuard\Seo\SiteUrls;

require_once __DIR__ . '/api/Auth/Csrf.php';
require_once __DIR__ . '/api/Seo/SiteUrls.php';

$configuration = Csrf::configuration();
Csrf::applyTransportSecurityHeaders($configuration);
header('Content-Type: application/xml; charset=utf-8');

$publicPaths = [
    '/',
    '/rooms',
    '/rooms/01',
    '/rooms/02',
    '/rooms/03',
    '/rooms/04',
    '/rooms/05',
    '/rooms/06',
    '/rooms/07',
    '/rooms/08',
    '/resources',
    '/legal/privacy',
    '/legal/cookies',
    '/legal/terms',
];

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
if (Csrf::indexingEnabled($configuration)) {
    foreach ($publicPaths as $path) {
        $url = htmlspecialchars(SiteUrls::absolute($configuration, $path), ENT_XML1 | ENT_QUOTES, 'UTF-8');
        echo '<url><loc>' . $url . '</loc></url>';
    }
}
echo '</urlset>';
