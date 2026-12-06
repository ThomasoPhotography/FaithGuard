<?php
http_response_code(404);
if (session_status() === PHP_SESSION_ACTIVE) {
    session_write_close();
}
header_remove('Set-Cookie');
$faithguardNotFoundPage = true;
$pageTitle = 'Page not found | FaithGuard';
$pageDescription = 'The page you requested could not be found.';
$canonicalPath = '/404';
$breadcrumbs = [
    ['label' => 'Home', 'href' => '/'],
    ['label' => 'Page not found', 'href' => '/404'],
];

require __DIR__ . '/partials/head.php';
require __DIR__ . '/partials/header.php';
?>
<main id="main-content" tabindex="-1">
    <?php require __DIR__ . '/partials/breadcrumbs.php'; ?>
    <section class="c-hero" aria-labelledby="not-found-title">
        <div class="c-hero__copy">
            <p class="c-eyebrow">404</p>
            <h1 id="not-found-title">We couldn't find that page</h1>
            <p>It may have moved, or the address may be incorrect.</p>
            <a class="c-button c-button--primary" href="/">Return home</a>
        </div>
    </section>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
