<?php
$pageTitle = 'Room 03: Prayer & Devotion | FaithGuard';
$pageDescription = 'Practice everyday prayer and quiet forms of devotion.';
$roomSlug = isset($canonicalRoomSlug) && is_string($canonicalRoomSlug) ? $canonicalRoomSlug : 'prayer-and-devotion';
$canonicalPath = '/rooms/' . $roomSlug;
$breadcrumbs = [['label' => 'Home', 'href' => '/'], ['label' => 'Rooms', 'href' => '/rooms'], ['label' => 'Prayer & Devotion', 'href' => $canonicalPath]];
require __DIR__ . '/../partials/head.php'; require __DIR__ . '/../partials/header.php';
?>
<main id="main-content" tabindex="-1"><?php require __DIR__ . '/../partials/breadcrumbs.php'; ?>
<section class="c-page-section" aria-labelledby="room-title">
    <p class="c-eyebrow">Room 03</p>
    <h1 id="room-title">Prayer &amp; Devotion</h1>
    <article class="c-room-content">
        <p>Prayer is a quiet turning of the heart toward God. You need not begin with eloquent words or steady feelings; begin with attention, gratitude, petition, and trust.</p>
        <h2>Prayer prompt</h2>
        <p>Become still. Praise God for his goodness, offer any need honestly, and place the people entrusted to you in his care.</p>
        <h2>Reflection prompt</h2>
        <p>What has occupied your heart today? What would it mean to bring that concern before God and listen for the next faithful step? Matthew 6:6 may guide private prayer.</p>
        <p><strong>For further study:</strong> Catechism of the Catholic Church 2559–2565.</p>
        <a class="c-button c-button--primary" href="/resources.php?category=Prayer">Explore prayer resources</a>
    </article>
</section>
</main>
<?php require __DIR__ . '/../partials/footer.php'; ?>
