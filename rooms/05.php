<?php
$pageTitle = 'Room 05: The Saints | FaithGuard';
$pageDescription = 'Learn from the faithful witness of the saints.';
$roomSlug = isset($canonicalRoomSlug) && is_string($canonicalRoomSlug) ? $canonicalRoomSlug : 'the-saints';
$canonicalPath = '/rooms/' . $roomSlug;
$breadcrumbs = [['label' => 'Home', 'href' => '/'], ['label' => 'Rooms', 'href' => '/rooms'], ['label' => 'The Saints', 'href' => $canonicalPath]];
require __DIR__ . '/../partials/head.php'; require __DIR__ . '/../partials/header.php';
?>
<main id="main-content" tabindex="-1"><?php require __DIR__ . '/../partials/breadcrumbs.php'; ?>
<section class="c-page-section" aria-labelledby="room-title">
    <p class="c-eyebrow">Room 05</p>
    <h1 id="room-title">The Saints</h1>
    <article class="c-room-content">
        <p>The saints show varied paths of fidelity within the one life of Christ. Their witness may encourage you, not by inviting comparison or guilt, but by making holiness seem concrete, lived, and shared.</p>
        <h2>Prayer prompt</h2>
        <p>Remember a saint you admire. Ask God to grant you whatever virtue that person sought, and pray for the grace of companionship in the Church.</p>
        <h2>Reflection prompt</h2>
        <p>Which ordinary virtue might grow in your life: patience, courage, hospitality, truthfulness, or prayer? What small choice could make that virtue visible today?</p>
        <p><strong>For further study:</strong> Catechism of the Catholic Church 828–829 and 956–957.</p>
        <a class="c-button c-button--primary" href="/resources.php">Explore Church resources</a>
    </article>
</section>
</main>
<?php require __DIR__ . '/../partials/footer.php'; ?>
