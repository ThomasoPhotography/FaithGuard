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

$pageTitle = 'FaithGuard | Catholic learning and formation';
$pageDescription = 'Explore eight FaithGuard rooms for Scripture, doctrine, prayer, and practical formation.';
$canonicalPath = '/';
$breadcrumbs = [['label' => 'Home', 'href' => '/']];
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

    <section class="c-hero" aria-labelledby="home-title">
        <div class="c-hero__copy">
            <p class="c-eyebrow">Learn. Reflect. Grow.</p>
            <h1 id="home-title">A clear path for Catholic formation</h1>
            <p>Move through Scripture, doctrine, prayer, and the life of the Church at a steady pace.</p>
            <a class="c-button c-button--primary" href="#rooms">Explore the rooms</a>
        </div>
    </section>

    <section class="c-rooms__section" id="rooms" aria-labelledby="rooms-title">
        <div class="c-section__heading">
            <p class="c-eyebrow">Explore</p>
            <h2 id="rooms-title" class="c-rooms__title">Eight rooms</h2>
        </div>
        <div class="c-room-grid">
            <?php foreach ($rooms as $room): ?>
                <?php
                $roomId = (int) $room['id'];
                if (!isset($roomCopy[$roomId])) {
                    continue;
                }
                $copy = $roomCopy[$roomId];
                ?>
                <article class="c-roomcard" id="room-<?= htmlspecialchars($copy[0], ENT_QUOTES, 'UTF-8') ?>">
                    <span class="c-roomcard__badge" aria-label="Room <?= htmlspecialchars($copy[0], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($copy[0], ENT_QUOTES, 'UTF-8') ?></span>
                    <h3 class="c-roomcard__title"><?= htmlspecialchars($copy[1], ENT_QUOTES, 'UTF-8') ?></h3>
                    <p class="c-roomcard__description"><?= htmlspecialchars($copy[2], ENT_QUOTES, 'UTF-8') ?></p>
                    <a class="c-roomcard__link" href="/rooms/<?= htmlspecialchars($room['slug'], ENT_QUOTES, 'UTF-8') ?>" aria-label="View <?= htmlspecialchars($copy[1], ENT_QUOTES, 'UTF-8') ?> room">Open room</a>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
