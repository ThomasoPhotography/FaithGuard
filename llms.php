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
    ['/rooms/01', 'Room 01: Scripture', 'Read and pray with the biblical text.'],
    ['/rooms/02', 'Room 02: Doctrine', 'Study the foundations of Catholic belief.'],
    ['/rooms/03', 'Room 03: Prayer', 'Practice everyday prayer and devotion.'],
    ['/rooms/04', 'Room 04: Sacraments', 'Learn about the sacraments.'],
    ['/rooms/05', 'Room 05: Church', 'Explore the Church and her Tradition.'],
    ['/rooms/06', 'Room 06: Morality', 'Discern choices through conscience and grace.'],
    ['/rooms/07', 'Room 07: Service', 'Explore Christian service and love of neighbor.'],
    ['/rooms/08', 'Room 08: Formation', 'Build a steady rhythm of formation.'],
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
