<?php
$pageTitle = 'Room 02: The Sacraments | FaithGuard';
$pageDescription = 'Learn how Christ comes to meet us through the sacraments.';
$roomSlug = isset($canonicalRoomSlug) && is_string($canonicalRoomSlug) ? $canonicalRoomSlug : 'the-sacraments';
$canonicalPath = '/rooms/' . $roomSlug;
$breadcrumbs = [['label' => 'Home', 'href' => '/'], ['label' => 'Rooms', 'href' => '/rooms'], ['label' => 'The Sacraments', 'href' => $canonicalPath]];
require __DIR__ . '/../partials/head.php'; require __DIR__ . '/../partials/header.php';
?>
<main id="main-content" tabindex="-1"><?php require __DIR__ . '/../partials/breadcrumbs.php'; ?>
<section class="c-page-section" aria-labelledby="room-title">
    <p class="c-eyebrow">Room 02</p>
    <h1 id="room-title">The Sacraments</h1>
    <article class="c-room-content">
        <p>The sacraments are signs of grace through which Christ continues to meet his Church. Water, oil, bread, wine, touch, and spoken promises enter ordinary life as visible signs of God's saving action.</p>
        <h2>Prayer prompt</h2>
        <p>Give thanks for the sacramental grace you have received or desire to receive. Name Christ as the source of every grace and ask for a willing heart.</p>
        <h2>Reflection prompt</h2>
        <p>How might one sacrament shape the way you live this week? Consider the grace it communicates, its place in the Church, and the response it asks of you.</p>
        <p><strong>For further study:</strong> Catechism of the Catholic Church 1113–1116.</p>
        <a class="c-button c-button--primary" href="/resources.php?category=Sacraments">Explore sacrament resources</a>
    </article>
</section>
</main>
<?php require __DIR__ . '/../partials/footer.php'; ?>
