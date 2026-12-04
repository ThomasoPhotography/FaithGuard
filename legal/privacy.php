<?php
require_once __DIR__ . '/../api/Policy/PublishedPolicy.php';

$policyUnavailable = false;
try {
    $publishedPolicy = \FaithGuard\Policy\PublishedPolicy::find('privacy');
} catch (\FaithGuard\Policy\PolicyUnavailableException $exception) {
    http_response_code(503);
    $publishedPolicy = null;
    $policyUnavailable = true;
}
$pageTitle = $publishedPolicy !== null
    ? $publishedPolicy['title'] . ' | FaithGuard'
    : 'Privacy Policy | FaithGuard';
$pageDescription = 'How FaithGuard handles account data and private growth records.';
$canonicalPath = '/legal/privacy';
$breadcrumbs = [
    ['label' => 'Home', 'href' => '/'],
    ['label' => 'Privacy Policy', 'href' => '/legal/privacy'],
];

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/header.php';
?>
<main id="main-content" tabindex="-1">
    <?php require __DIR__ . '/../partials/breadcrumbs.php'; ?>
    <section class="c-legal-prose" aria-labelledby="privacy-title">
        <h1 id="privacy-title">Privacy Policy</h1>
        <?php if ($policyUnavailable): ?>
            <p class="c-alert" role="alert">The current published version could not be loaded. The information below may not reflect the latest version.</p>
        <?php endif; ?>
        <?php if ($publishedPolicy !== null): ?>
            <p>Version <?= (int) $publishedPolicy['version'] ?></p>
            <div class="c-policy-body"><?= nl2br(htmlspecialchars($publishedPolicy['body'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')) ?></div>
        <?php else: ?>
            <p>FaithGuard processes account information only to provide and secure the service. Growth answers and private notes are encrypted at rest and are not made available to administrators.</p>
            <h2>Account data</h2>
            <p>Account records include the information needed for authentication and the member's preferred biblical book.</p>
            <h2>Private growth data</h2>
            <p>Signed-in members can export or erase their private growth answers, questionnaire results, and notes from the private-data page. These actions do not delete the member account.</p>
            <h2>Cookies</h2>
            <p>FaithGuard uses strictly necessary session and consent preferences. Optional cookie categories are not enabled without consent.</p>
        <?php endif; ?>
    </section>
</main>
<?php require __DIR__ . '/../partials/footer.php'; ?>
