<?php

if (!isset($resource) || !is_array($resource)) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

$pageTitle = $resource['title'] . ' | FaithGuard';
$pageDescription = $resource['summary'];
$canonicalPath = '/resources/' . $resource['slug'];
$breadcrumbs = [
    ['label' => 'Home', 'href' => '/'],
    ['label' => 'Resources', 'href' => '/resources'],
    ['label' => $resource['title'], 'href' => $canonicalPath],
];

require __DIR__ . '/partials/head.php';
require __DIR__ . '/partials/header.php';
?>
<main id="main-content" tabindex="-1">
    <?php require __DIR__ . '/partials/breadcrumbs.php'; ?>
    <article class="c-page-section">
        <p class="c-eyebrow"><?= htmlspecialchars($resource['category'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
        <h1><?= htmlspecialchars($resource['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h1>
        <div><?= nl2br(htmlspecialchars($resource['body'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')) ?></div>
        <p><a class="c-button" href="/resources">Back to resources</a></p>
    </article>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
