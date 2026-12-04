<?php require_once __DIR__ . '/../api/init.php'; ?>
<?php
$faithguardConfig = \FaithGuard\Auth\Csrf::configuration();
$consentConfig = isset($faithguardConfig['consent']) && is_array($faithguardConfig['consent'])
    ? $faithguardConfig['consent']
    : [];
$consentCookieName = isset($consentConfig['cookie_name']) && is_string($consentConfig['cookie_name'])
    && preg_match('/\A[A-Za-z0-9_-]{1,64}\z/', $consentConfig['cookie_name']) === 1
    ? $consentConfig['cookie_name']
    : 'faithguard_consent';
$consentDays = isset($consentConfig['days']) && is_int($consentConfig['days'])
    ? max(1, min(365, $consentConfig['days']))
    : 7;
$sessionConfig = isset($faithguardConfig['session']) && is_array($faithguardConfig['session'])
    ? $faithguardConfig['session']
    : [];
$consentSecure = isset($sessionConfig['cookie_secure']) && $sessionConfig['cookie_secure'] === true;
?>
<footer class="c-footer">
    <div class="c-footer__inner">
        <a class="c-brand c-brand--footer" href="/" aria-label="FaithGuard home">
            <img src="/assets/uploads/FaithGuard_Primary_Logo.svg" alt="" width="40" height="40">
            <span>FaithGuard</span>
        </a>
        <nav aria-label="Footer navigation">
            <ul class="c-footer__links">
                <li><a href="/rooms">Rooms</a></li>
                <li><a href="/resources.php">Resources</a></li>
                <li><a href="/quiz.php">Quiz</a></li>
                <li><a href="/legal/privacy">Privacy</a></li>
                <li><a href="/legal/cookies">Cookie policy</a></li>
                <li><a href="/legal/terms">Terms</a></li>
            </ul>
        </nav>
    </div>
    <p class="c-footer__copyright">&copy; <?= date('Y') ?> FaithGuard</p>
</footer>

<?php if (!\FaithGuard\Auth\Visitor::isAutomated()): ?>
<aside
    class="c-consent-banner"
    data-consent-banner
    data-cookie-name="<?= htmlspecialchars($consentCookieName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
    data-cookie-days="<?= $consentDays ?>"
    data-cookie-secure="<?= $consentSecure ? 'true' : 'false' ?>"
    hidden
    aria-label="Cookie preference"
>
    <div>
        <p class="c-consent-banner__title">Cookie preference</p>
        <p>FaithGuard currently uses necessary cookies only. Your preference is saved for <?= $consentDays ?> days.</p>
    </div>
    <div class="c-consent-banner__actions">
        <button class="c-button c-button--secondary" type="button" data-consent="necessary">Necessary only</button>
        <button class="c-button c-button--primary" type="button" data-consent="all">Accept all</button>
        <button class="c-consent-banner__dismiss" type="button" data-consent="dismiss" aria-label="Dismiss cookie notice">&times;</button>
    </div>
</aside>

<dialog class="c-modal" id="login-modal" aria-labelledby="login-title">
    <div class="c-modal__surface">
        <button class="c-modal__close" type="button" data-close-modal aria-label="Close sign-in dialog">&times;</button>
        <h2 id="login-title">Sign in</h2>
        <form method="post" action="/auth?route=login" data-auth-form="login">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
            <label for="login-email">Email</label>
            <input id="login-email" name="email" type="email" maxlength="254" required autocomplete="email">
            <label for="login-password">Password</label>
            <input id="login-password" name="password" type="password" required autocomplete="current-password">
            <div class="c-alert" data-auth-status role="status" hidden></div>
            <button class="c-button c-button--primary" type="submit">Sign in</button>
        </form>
    </div>
</dialog>

<dialog class="c-modal" id="register-modal" aria-labelledby="register-title">
    <div class="c-modal__surface">
        <button class="c-modal__close" type="button" data-close-modal aria-label="Close create-account dialog">&times;</button>
        <h2 id="register-title">Create account</h2>
        <div data-register-content>
            <?= \FaithGuard\Auth\AuthController::registrationForm() ?>
        </div>
    </div>
</dialog>
<?php endif; ?>

<script src="/assets/vendor/bootstrap/bootstrap.bundle.min.js" defer></script>
</body>
</html>
