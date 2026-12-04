<?php
$pageTitle = 'Room 04: Church Teaching | FaithGuard';
$pageDescription = 'Approach Catholic teaching with patience and questions.';
$roomSlug = isset($canonicalRoomSlug) && is_string($canonicalRoomSlug) ? $canonicalRoomSlug : 'church-teaching';
$canonicalPath = '/rooms/' . $roomSlug;
$breadcrumbs = [['label' => 'Home', 'href' => '/'], ['label' => 'Rooms', 'href' => '/rooms'], ['label' => 'Church Teaching', 'href' => $canonicalPath]];
require __DIR__ . '/../partials/head.php'; require __DIR__ . '/../partials/header.php';
?>
<main id="main-content" tabindex="-1"><?php require __DIR__ . '/../partials/breadcrumbs.php'; ?>
<section class="c-page-section" aria-labelledby="room-title">
    <p class="c-eyebrow">Room 04</p>
    <h1 id="room-title">Church Teaching</h1>
    <article class="c-room-content">
        <p>Catholic teaching presents the faith received from Christ and handed on through Scripture and Tradition. Study it with patience, ask honest questions, and seek a pastor or teacher when matters remain difficult.</p>
        <h2>Prayer prompt</h2>
        <p>Thank God for the truth entrusted to the Church. Ask for humility where you are certain and courage where you must continue learning.</p>
        <h2>Reflection prompt</h2>
        <p>Which teaching would you like to understand more clearly? What question can you examine with a reliable source rather than an isolated claim?</p>
        <p><strong>For further study:</strong> Catechism of the Catholic Church 74–79 and 85–87.</p>
        <a class="c-button c-button--primary" href="/resources.php?category=Doctrine">Explore doctrine resources</a>
    </article>
</section>
</main>
<?php require __DIR__ . '/../partials/footer.php'; ?>
