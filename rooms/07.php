<?php
$pageTitle = 'Room 07: Moral Life | FaithGuard';
$pageDescription = 'Discern choices through conscience, Scripture, and grace.';
$roomSlug = isset($canonicalRoomSlug) && is_string($canonicalRoomSlug) ? $canonicalRoomSlug : 'moral-life';
$canonicalPath = '/rooms/' . $roomSlug;
$breadcrumbs = [['label' => 'Home', 'href' => '/'], ['label' => 'Rooms', 'href' => '/rooms'], ['label' => 'Moral Life', 'href' => $canonicalPath]];
require __DIR__ . '/../partials/head.php'; require __DIR__ . '/../partials/header.php';
?>
<main id="main-content" tabindex="-1"><?php require __DIR__ . '/../partials/breadcrumbs.php'; ?>
<section class="c-page-section" aria-labelledby="room-title">
    <p class="c-eyebrow">Room 07</p>
    <h1 id="room-title">Moral Life</h1>
    <article class="c-room-content">
        <p>A well-formed conscience receives truth, weighs circumstances honestly, seeks God's grace, and chooses the good. Formation is a patient practice; it includes Scripture, reason, Church teaching, prayer, repentance, and accompaniment.</p>
        <h2>Prayer prompt</h2>
        <p>Ask for truth and charity in your discernment. Present the possible choices without rushing, and seek guidance from a trusted priest or pastoral minister when the matter is serious or difficult.</p>
        <h2>Reflection prompt</h2>
        <p>What choice is before you? What good is at stake, who may be affected, and what does reliable Catholic teaching suggest? Bring Luke 10:27 or another relevant passage into prayer.</p>
        <p><strong>For further study:</strong> Catechism of the Catholic Church 1776–1782 and 2447.</p>
        <p>Sensitive pastoral care is personal care: an online room or reflection is not a substitute for a priest, pastoral minister, or qualified professional. Seek appropriate help rather than carrying a serious matter alone.</p>
        <a class="c-button c-button--primary" href="/resources.php?category=Doctrine">Explore moral formation</a>
    </article>
</section>
</main>
<?php require __DIR__ . '/../partials/footer.php'; ?>
