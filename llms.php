<?php

use FaithGuard\Auth\Csrf;
use FaithGuard\Database\ConnectionFactory;
use FaithGuard\Repository\ResourceRepository;
use FaithGuard\Repository\RoomRepository;
use FaithGuard\Seo\SiteUrls;

require_once __DIR__ . '/api/Auth/Csrf.php';
require_once __DIR__ . '/api/Database/ConnectionFactory.php';
require_once __DIR__ . '/api/Repository/ResourceRepository.php';
require_once __DIR__ . '/api/Repository/RoomRepository.php';
require_once __DIR__ . '/api/Seo/SiteUrls.php';

try {
    $configuration = Csrf::configuration();
    Csrf::applyTransportSecurityHeaders($configuration);
    header('Content-Type: text/plain; charset=utf-8');

    if (!Csrf::indexingEnabled($configuration)) {
        exit;
    }

    $pdo = ConnectionFactory::fromConfig($configuration);
    $rooms = (new RoomRepository($pdo))->listRooms();
    $resources = (new ResourceRepository($pdo))->listResources();
} catch (Throwable $exception) {
    error_log('FaithGuard could not generate llms.txt because the database is unavailable.');
    http_response_code(503);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Public page list temporarily unavailable.';
    exit;
}

$pages = [
    ['/', 'Home', 'An introduction to FaithGuard and its learning rooms.'],
    ['/rooms', 'Rooms', 'An overview of eight Catholic learning rooms.'],
    ['/resources', 'Resource library', 'Browse learning guides and practical resources.'],
];

$roomDescriptions = [
    'sacred-scripture' => ['Room 01: Scripture', 'Read and pray with the biblical text.'],
    'the-sacraments' => ['Room 02: The Sacraments', 'Learn about the sacraments.'],
    'prayer-and-devotion' => ['Room 03: Prayer & Devotion', 'Practice everyday prayer and devotion.'],
    'church-teaching' => ['Room 04: Church Teaching', 'Study Catholic teaching and tradition.'],
    'the-saints' => ['Room 05: The Saints', 'Learn from faithful witnesses to Christ.'],
    'liturgy-and-seasons' => ['Room 06: Liturgy & Seasons', 'Enter the Church year through worship.'],
    'moral-life' => ['Room 07: Moral Life', 'Discern choices through conscience and grace.'],
    'community-and-mission' => ['Room 08: Community & Mission', 'Live faith through fellowship and service.'],
];

foreach ($rooms as $room) {
    $description = isset($roomDescriptions[$room['slug']])
        ? $roomDescriptions[$room['slug']]
        : ['Formation room', 'Explore a public FaithGuard formation room.'];
    $pages[] = ['/rooms/' . $room['slug'], $description[0], $description[1]];
}
foreach ($resources as $resource) {
    $pages[] = [
        '/resources/' . $resource['slug'],
        $resource['title'],
        $resource['summary'],
    ];
}

header('Content-Type: text/plain; charset=utf-8');
echo "# FaithGuard\n\n";
echo "> A Catholic learning companion with guided rooms for Scripture, doctrine, prayer, the sacraments, the Church, morality, service, and formation.\n\n";
echo "## Public pages\n\n";
foreach ($pages as [$path, $title, $description]) {
    echo '- [' . $title . '](' . SiteUrls::absolute($configuration, $path) . '): ' . $description . "\n";
}
echo "\n## Usage note\n\n";
echo "Use these public pages as navigation context. Verify source references and distinguish FaithGuard material from official Church documents.\n";
