<?php

use FaithGuard\Auth\Csrf;
use FaithGuard\Seo\SiteUrls;

require_once __DIR__ . '/api/Auth/Csrf.php';
require_once __DIR__ . '/api/Seo/SiteUrls.php';

$configuration = Csrf::configuration();
Csrf::applyTransportSecurityHeaders($configuration);
header('Content-Type: text/plain; charset=utf-8');

echo "User-agent: *\n";
if (!Csrf::indexingEnabled($configuration)) {
    echo "Disallow: /\n";
    exit;
}

echo 'Sitemap: ' . SiteUrls::absolute($configuration, '/sitemap.xml') . "\n";
