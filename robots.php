<?php

use FaithGuard\Auth\Csrf;
use FaithGuard\Seo\SiteUrls;

require_once __DIR__ . '/src/Auth/Csrf.php';
require_once __DIR__ . '/src/Seo/SiteUrls.php';

$configuration = Csrf::configuration();
Csrf::applyTransportSecurityHeaders($configuration);
header('Content-Type: text/plain; charset=utf-8');

echo "User-agent: *\n";
if (!Csrf::indexingEnabled($configuration)) {
    echo "Disallow: /\n";
    exit;
}

echo "Disallow: /auth\n";
echo "Disallow: /auth.php\n";
echo "Disallow: /quiz\n";
echo "Disallow: /admin\n";
echo "Disallow: /account\n";
echo "Disallow: /dashboard\n";
echo "Disallow: /notebook\n";
echo "Disallow: /settings\n";
echo "Disallow: /login\n";
echo "Disallow: /register\n";
echo 'Sitemap: ' . SiteUrls::absolute($configuration, '/sitemap.xml') . "\n";
