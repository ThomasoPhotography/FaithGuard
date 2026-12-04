<?php
$pageTitle = 'Room 01: Sacred Scripture | FaithGuard';
$pageDescription = 'Read Scripture attentively and carry a word of God into prayer.';
$roomSlug = isset($canonicalRoomSlug) && is_string($canonicalRoomSlug) ? $canonicalRoomSlug : 'sacred-scripture';
$canonicalPath = '/rooms/' . $roomSlug;
$breadcrumbs = [['label' => 'Home', 'href' => '/'], ['label' => 'Rooms', 'href' => '/rooms'], ['label' => 'Sacred Scripture', 'href' => $canonicalPath]];
require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/header.php';
?>
<main id="main-content" tabindex="-1">
    <?php require __DIR__ . '/../partials/breadcrumbs.php'; ?>
    <section class="c-page-section" aria-labelledby="room-title">
        <p class="c-eyebrow">Room 01</p>
        <h1 id="room-title">Sacred Scripture</h1>
        <article class="c-room-content">
            <p>Scripture is God's word entrusted to the Church. Read slowly, remain attentive to its meaning in the whole tradition, and let one image or phrase accompany you through the day.</p>
            <h2>Prayer prompt</h2>
            <p>Ask the Holy Spirit to open your understanding. Read a short passage once for context, then read it again and notice what draws your attention.</p>
            <h2>Reflection prompt</h2>
            <p>What does this passage reveal about God? Where might he be inviting you to listen, trust, repent, or act? Hold Psalm 46:10 or a verse of your choosing in quiet prayer.</p>
            <p><strong>For further study:</strong> Catechism of the Catholic Church 131–133.</p>
            <a class="c-button c-button--primary" href="/resources.php?q=Lectio">Explore Scripture resources</a>
        </article>
    </section>
</main>
<?php require __DIR__ . '/../partials/footer.php'; ?>
