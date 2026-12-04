<?php
$pageTitle = 'Room 08: Community & Mission | FaithGuard';
$pageDescription = 'Live faith through fellowship and service to others.';
$roomSlug = isset($canonicalRoomSlug) && is_string($canonicalRoomSlug) ? $canonicalRoomSlug : 'community-and-mission';
$canonicalPath = '/rooms/' . $roomSlug;
$breadcrumbs = [['label' => 'Home', 'href' => '/'], ['label' => 'Rooms', 'href' => '/rooms'], ['label' => 'Community & Mission', 'href' => $canonicalPath]];
require __DIR__ . '/../partials/head.php'; require __DIR__ . '/../partials/header.php';
?>
<main id="main-content" tabindex="-1"><?php require __DIR__ . '/../partials/breadcrumbs.php'; ?>
<section class="c-page-section" aria-labelledby="room-title">
    <p class="c-eyebrow">Room 08</p>
    <h1 id="room-title">Community &amp; Mission</h1>
    <article class="c-room-content">
        <p>Faith takes concrete form in the Church and in love of neighbor. Community can support prayer and witness; mission begins with faithful presence and concrete works of mercy.</p>
        <h2>Prayer prompt</h2>
        <p>Offer your gifts, limits, relationships, and work to God. Ask for a generous heart that serves others without seeking control or applause.</p>
        <h2>Reflection prompt</h2>
        <p>Whose needs are close to you, and how might you respond faithfully? Choose one small act supported by prayer and honest companionship, guided by Matthew 25:31–40.</p>
        <p><strong>For further study:</strong> Catechism of the Catholic Church 1878–1885 and 2447.</p>
        <a class="c-button c-button--primary" href="/resources.php?category=Service">Explore service resources</a>
    </article>
</section>
</main>
<?php require __DIR__ . '/../partials/footer.php'; ?>
