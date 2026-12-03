<?php require_once __DIR__ . '/../src/Auth/bootstrap.php'; ?>
<footer class="c-footer">
    <div class="c-footer__inner">
        <a class="c-brand c-brand--footer" href="/" aria-label="FaithGuard home">
            <img src="/assets/uploads/FaithGuard_Primary_Logo.svg" alt="" width="40" height="40">
            <span>FaithGuard</span>
        </a>
        <nav aria-label="Footer navigation">
            <ul class="c-footer__links">
                <li><a href="#rooms">Rooms</a></li>
                <li><a href="/resources.php">Resources</a></li>
                <li><a href="/legal/privacy">Privacy</a></li>
                <li><a href="/legal/cookies">Cookie policy</a></li>
                <li><a href="/legal/terms">Terms</a></li>
            </ul>
        </nav>
    </div>
    <p class="c-footer__copyright">&copy; <?= date('Y') ?> FaithGuard</p>
</footer>

<aside class="c-consent-banner" data-consent-banner hidden aria-label="Cookie preference">
    <div>
        <p class="c-consent-banner__title">Cookie preference</p>
        <p>Choose whether FaithGuard may remember your cookie preference.</p>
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
        <form method="post" action="/auth.php?route=login" data-auth-form="login">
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

</body>
</html>
