<?php

use FaithGuard\Auth\Csrf;
use FaithGuard\Seo\SiteUrls;

require_once __DIR__ . '/api/Auth/Csrf.php';
require_once __DIR__ . '/api/Seo/SiteUrls.php';

$configuration = Csrf::configuration();
Csrf::applyTransportSecurityHeaders($configuration);
header('Content-Type: text/plain; charset=utf-8');

if (!Csrf::indexingEnabled($configuration)) {
    exit;
}

$pages = [
    ['/', 'Home', 'An introduction to FaithGuard and its learning rooms.'],
    ['/rooms', 'Rooms', 'An overview of eight Catholic learning rooms.'],
    ['/rooms/sacred-scripture', 'Room 01: Scripture', 'Read and pray with the biblical text.'],
    ['/rooms/the-sacraments', 'Room 02: The Sacraments', 'Learn about the sacraments.'],
    ['/rooms/prayer-and-devotion', 'Room 03: Prayer & Devotion', 'Practice everyday prayer and devotion.'],
    ['/rooms/church-teaching', 'Room 04: Church Teaching', 'Study Catholic teaching and tradition.'],
    ['/rooms/the-saints', 'Room 05: The Saints', 'Learn from faithful witnesses to Christ.'],
    ['/rooms/liturgy-and-seasons', 'Room 06: Liturgy & Seasons', 'Enter the Church year through worship.'],
    ['/rooms/moral-life', 'Room 07: Moral Life', 'Discern choices through conscience and grace.'],
    ['/rooms/community-and-mission', 'Room 08: Community & Mission', 'Live faith through fellowship and service.'],
    ['/resources', 'Resource library', 'Browse learning guides and practical resources.'],
];

echo "# FaithGuard\n\n";
echo "> A Catholic learning companion with guided rooms for Scripture, doctrine, prayer, the sacraments, the Church, morality, service, and formation.\n\n";
echo "## Public pages\n\n";
foreach ($pages as [$path, $title, $description]) {
    echo '- [' . $title . '](' . SiteUrls::absolute($configuration, $path) . '): ' . $description . "\n";
}
echo "\n## Usage note\n\n";
echo "Use these public pages as navigation context. Verify source references and distinguish FaithGuard material from official Church documents.\n";
