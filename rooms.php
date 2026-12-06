<?php
use FaithGuard\Auth\Csrf;
use FaithGuard\Database\ConnectionFactory;
use FaithGuard\Repository\RoomRepository;

require_once __DIR__ . '/api/Auth/Csrf.php';
require_once __DIR__ . '/api/Database/ConnectionFactory.php';
require_once __DIR__ . '/api/Repository/RoomRepository.php';

try {
    $roomRepository = new RoomRepository(ConnectionFactory::fromConfig(Csrf::configuration()));
    $rooms = $roomRepository->listRooms();
} catch (Throwable $exception) {
    error_log('FaithGuard could not load rooms because the database is unavailable.');
    require __DIR__ . '/partials/service-unavailable.php';
    exit;
}

$pageTitle = 'Formation Rooms | FaithGuard';
$pageDescription = 'Explore eight guided rooms for Scripture, doctrine, prayer, sacraments, Church, morality, service, and formation.';
$canonicalPath = '/rooms';
$breadcrumbs = [
    ['label' => 'Home', 'href' => '/'],
    ['label' => 'Rooms', 'href' => '/rooms'],
];
$roomCopy = [
    1 => ['01', 'Sacred Scripture', 'Read and pray with the biblical text.'],
    2 => ['02', 'The Sacraments', 'Meet Christ through the signs of grace.'],
    3 => ['03', 'Prayer & Devotion', 'Practice everyday prayer and devotion.'],
    4 => ['04', 'Church Teaching', 'Approach Catholic faith with patience and questions.'],
    5 => ['05', 'The Saints', 'Learn from faithful witnesses to Christ.'],
    6 => ['06', 'Liturgy & Seasons', 'Enter the Church year through worship.'],
    7 => ['07', 'Moral Life', 'Discern choices through conscience and grace.'],
    8 => ['08', 'Community & Mission', 'Live faith through fellowship and service.'],
];

require __DIR__ . '/partials/head.php';
require __DIR__ . '/partials/header.php';
?>
<main id="main-content" tabindex="-1">
    <?php require __DIR__ . '/partials/breadcrumbs.php'; ?>
    <section class="c-page-section c-room" aria-labelledby="rooms-title">
        <p class="c-eyebrow">Explore</p>
        <h1 id="rooms-title">Eight rooms for Catholic formation</h1>
        <div class="c-room__grid">
            <?php foreach ($rooms as $room): ?>
                <?php
                $roomId = (int) $room['id'];
                if (!isset($roomCopy[$roomId])) {
                    continue;
                }
                $copy = $roomCopy[$roomId];
                ?>
                <article class="c-roomcard">
                    <span class="c-roomcard__badge" aria-label="Room <?= htmlspecialchars($copy[0], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($copy[0], ENT_QUOTES, 'UTF-8') ?></span>
                    <h2><?= htmlspecialchars($copy[1], ENT_QUOTES, 'UTF-8') ?></h2>
                    <p><?= htmlspecialchars($copy[2], ENT_QUOTES, 'UTF-8') ?></p>
                    <a class="c-roomcard__link" href="/rooms/<?= htmlspecialchars($room['slug'], ENT_QUOTES, 'UTF-8') ?>">Open room</a>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
