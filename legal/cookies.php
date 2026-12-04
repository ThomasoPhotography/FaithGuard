<?php
require_once __DIR__ . '/../src/Policy/PublishedPolicy.php';

$policyUnavailable = false;
try {
    $publishedPolicy = \FaithGuard\Policy\PublishedPolicy::find('cookies');
} catch (\FaithGuard\Policy\PolicyUnavailableException $exception) {
    http_response_code(503);
    $publishedPolicy = null;
    $policyUnavailable = true;
}
$pageTitle = $publishedPolicy !== null
    ? $publishedPolicy['title'] . ' | FaithGuard'
    : 'Cookie Policy | FaithGuard';
$pageDescription = 'FaithGuard cookie and consent preference information.';
$canonicalPath = '/legal/cookies';
$breadcrumbs = [
    ['label' => 'Home', 'href' => '/'],
    ['label' => 'Cookie Policy', 'href' => '/legal/cookies'],
];

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/header.php';
?>
<main id="main-content" tabindex="-1">
    <?php require __DIR__ . '/../partials/breadcrumbs.php'; ?>
    <section class="c-legal-prose" aria-labelledby="cookies-title">
        <h1 id="cookies-title">Cookie Policy</h1>
        <?php if ($policyUnavailable): ?>
            <p class="c-alert" role="alert">The current published version could not be loaded. The information below may not reflect the latest version.</p>
        <?php endif; ?>
        <?php if ($publishedPolicy !== null): ?>
            <p>Version <?= (int) $publishedPolicy['version'] ?></p>
            <div class="c-policy-body"><?= nl2br(htmlspecialchars($publishedPolicy['body'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')) ?></div>
        <?php else: ?>
            <p>The consent preference lasts seven days. FaithGuard currently uses necessary session and consent cookies only; no optional tracking or analytics cookies are active.</p>
            <h2>Necessary cookies</h2>
            <p>The PHP session cookie supports authentication and security. It is HttpOnly and uses the configured Secure and SameSite settings.</p>
            <h2>Consent cookie</h2>
            <p>The consent cookie records your choice for seven days. Accepting all records your preference; it does not enable optional cookies that are not currently in use.</p>
        <?php endif; ?>
    </section>
</main>
<?php require __DIR__ . '/../partials/footer.php'; ?>
