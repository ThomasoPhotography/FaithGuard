<?php
$pageTitle = 'Formation Rooms | FaithGuard';
$pageDescription = 'Explore eight guided rooms for Scripture, doctrine, prayer, sacraments, Church, morality, service, and formation.';
$canonicalPath = '/rooms';
$breadcrumbs = [
    ['label' => 'Home', 'href' => '/'],
    ['label' => 'Rooms', 'href' => '/rooms'],
];
$rooms = [
    ['01', 'Sacred Scripture', 'Read and pray with the biblical text.'],
    ['02', 'The Sacraments', 'Meet Christ through the signs of grace.'],
    ['03', 'Prayer & Devotion', 'Practice everyday prayer and devotion.'],
    ['04', 'Church Teaching', 'Approach Catholic faith with patience and questions.'],
    ['05', 'The Saints', 'Learn from faithful witnesses to Christ.'],
    ['06', 'Liturgy & Seasons', 'Enter the Church year through worship.'],
    ['07', 'Moral Life', 'Discern choices through conscience and grace.'],
    ['08', 'Community & Mission', 'Live faith through fellowship and service.'],
];

require __DIR__ . '/partials/head.php';
require __DIR__ . '/partials/header.php';
?>
<main id="main-content" tabindex="-1">
    <?php require __DIR__ . '/partials/breadcrumbs.php'; ?>
    <section class="c-page-section" aria-labelledby="rooms-title">
        <p class="c-eyebrow">Explore</p>
        <h1 id="rooms-title">Eight rooms for Catholic formation</h1>
        <div class="c-room-grid">
            <?php foreach ($rooms as $room): ?>
                <article class="c-room-card">
                    <span class="c-room-card__badge" aria-label="Room <?= htmlspecialchars($room[0], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($room[0], ENT_QUOTES, 'UTF-8') ?></span>
                    <h2><?= htmlspecialchars($room[1], ENT_QUOTES, 'UTF-8') ?></h2>
                    <p><?= htmlspecialchars($room[2], ENT_QUOTES, 'UTF-8') ?></p>
                    <a class="c-room-card__link" href="/rooms/<?= htmlspecialchars($room[0], ENT_QUOTES, 'UTF-8') ?>">Open room</a>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
