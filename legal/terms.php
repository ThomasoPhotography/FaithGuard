<?php
require_once __DIR__ . '/../src/Policy/PublishedPolicy.php';

$policyUnavailable = false;
try {
    $publishedPolicy = \FaithGuard\Policy\PublishedPolicy::find('terms');
} catch (\FaithGuard\Policy\PolicyUnavailableException $exception) {
    http_response_code(503);
    $publishedPolicy = null;
    $policyUnavailable = true;
}
$pageTitle = $publishedPolicy !== null
    ? $publishedPolicy['title'] . ' | FaithGuard'
    : 'Terms of Use | FaithGuard';
$pageDescription = 'Terms for using FaithGuard Catholic formation resources.';
$canonicalPath = '/legal/terms';
$breadcrumbs = [
    ['label' => 'Home', 'href' => '/'],
    ['label' => 'Terms of Use', 'href' => '/legal/terms'],
];

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/header.php';
?>
<main id="main-content" tabindex="-1">
    <?php require __DIR__ . '/../partials/breadcrumbs.php'; ?>
    <section class="c-legal-prose" aria-labelledby="terms-title">
        <h1 id="terms-title">Terms of Use</h1>
        <?php if ($policyUnavailable): ?>
            <p class="c-alert" role="alert">The current published version could not be loaded. The information below may not reflect the latest version.</p>
        <?php endif; ?>
        <?php if ($publishedPolicy !== null): ?>
            <p>Version <?= (int) $publishedPolicy['version'] ?></p>
            <div class="c-policy-body"><?= nl2br(htmlspecialchars($publishedPolicy['body'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')) ?></div>
        <?php else: ?>
            <p>Use FaithGuard respectfully and lawfully. You are responsible for protecting your account credentials and for the accuracy of information you submit.</p>
            <h2>Formation resources</h2>
            <p>FaithGuard provides educational and devotional resources. It does not replace pastoral care, sacramental formation, or qualified professional support.</p>
            <h2>Account access</h2>
            <p>Do not attempt to access another member's data or misuse authenticated features. FaithGuard may suspend an account that violates these terms or applicable law.</p>
        <?php endif; ?>
    </section>
</main>
<?php require __DIR__ . '/../partials/footer.php'; ?>
