<?php
$pageTitle = 'Room 06: Liturgy & Seasons | FaithGuard';
$pageDescription = 'Enter the Church year and the rhythm of worship.';
$roomSlug = isset($canonicalRoomSlug) && is_string($canonicalRoomSlug) ? $canonicalRoomSlug : 'liturgy-and-seasons';
$canonicalPath = '/rooms/' . $roomSlug;
$breadcrumbs = [['label' => 'Home', 'href' => '/'], ['label' => 'Rooms', 'href' => '/rooms'], ['label' => 'Liturgy & Seasons', 'href' => $canonicalPath]];
require __DIR__ . '/../partials/head.php'; require __DIR__ . '/../partials/header.php';
?>
<main id="main-content" tabindex="-1"><?php require __DIR__ . '/../partials/breadcrumbs.php'; ?>
<section class="c-page-section" aria-labelledby="room-title">
    <p class="c-eyebrow">Room 06</p>
    <h1 id="room-title">Liturgy &amp; Seasons</h1>
    <article class="c-room-content">
        <p>The liturgical year carries the Church through the mysteries of Christ. Seasons of waiting, feast, repentance, and renewal help prayer take a visible rhythm rather than depend on passing emotion.</p>
        <h2>Prayer prompt</h2>
        <p>Notice the season of the Church. Ask for the grace it makes present: watchfulness, gratitude, conversion, compassion, or hope.</p>
        <h2>Reflection prompt</h2>
        <p>What would help you participate more attentively in Sunday Mass and the Church year: preparation, silence, gratitude, or a simple act of charity?</p>
        <p><strong>For further study:</strong> Catechism of the Catholic Church 1163–1165 and 1194.</p>
        <a class="c-button c-button--primary" href="/resources.php?category=Prayer">Explore liturgical resources</a>
    </article>
</section>
</main>
<?php require __DIR__ . '/../partials/footer.php'; ?>
