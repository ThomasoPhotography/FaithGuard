<?php
$pageTitle = 'FaithGuard | Catholic learning and formation';
$pageDescription = 'Explore eight FaithGuard rooms for Scripture, doctrine, prayer, and practical formation.';
$canonicalPath = '/';
$breadcrumbs = [['label' => 'Home', 'href' => '/']];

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

    <section class="c-rooms-section" id="rooms" aria-labelledby="rooms-title">
        <div class="c-section-heading">
            <p class="c-eyebrow">Explore</p>
            <h2 id="rooms-title">Eight rooms</h2>
        </div>
        <div class="c-room-grid">
            <?php
            $rooms = [
                ['01', 'Scripture', 'Read and pray with the biblical text.'],
                ['02', 'Doctrine', 'Study the foundations of Catholic belief.'],
                ['03', 'Prayer', 'Practice everyday prayer and devotion.'],
                ['04', 'Sacraments', 'Learn how grace enters ordinary life.'],
                ['05', 'Church', 'Understand the Church and her Tradition.'],
                ['06', 'Morality', 'Discern choices through conscience and grace.'],
                ['07', 'Service', 'See love of neighbor as Christian action.'],
                ['08', 'Formation', 'Build a sustainable rhythm of growth.'],
            ];
            foreach ($rooms as $room):
                $slug = strtolower(str_replace(' ', '-', $room[1]));
            ?>
                <article class="c-room-card" id="room-<?= htmlspecialchars($room[0], ENT_QUOTES, 'UTF-8') ?>">
                    <span class="c-room-card__badge" aria-label="Room <?= htmlspecialchars($room[0], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($room[0], ENT_QUOTES, 'UTF-8') ?></span>
                    <h3><?= htmlspecialchars($room[1], ENT_QUOTES, 'UTF-8') ?></h3>
                    <p><?= htmlspecialchars($room[2], ENT_QUOTES, 'UTF-8') ?></p>
                    <a class="c-room-card__link" href="#room-<?= htmlspecialchars($room[0], ENT_QUOTES, 'UTF-8') ?>" aria-label="View <?= htmlspecialchars($room[1], ENT_QUOTES, 'UTF-8') ?> room">Open room</a>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
