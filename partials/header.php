<?php
$isSignedIn = isset($_SESSION['user_id'])
    && isset($faithguardSessionValidated)
    && $faithguardSessionValidated === true;
$csrfToken = !\FaithGuard\Auth\Visitor::isAutomated()
    && isset($_SESSION['csrf_token']) && is_string($_SESSION['csrf_token'])
    ? $_SESSION['csrf_token']
    : '';
?>
<body>
<a class="c-skip-link" href="#main-content">Skip to main content</a>
<header class="c-header">
    <nav class="c-nav c-header__nav" aria-label="Primary navigation">
        <a class="c-brand" href="/" aria-label="FaithGuard home">
            <img src="/assets/uploads/FaithGuard_Primary_Logo.svg" alt="FaithGuard logo" class="c-brand__logo">
            <span>FaithGuard</span>
        </a>
        <button class="c-nav__toggle" type="button" aria-expanded="false" aria-controls="primary-menu">
            <span class="c-nav__toggle-label">Menu</span>
        </button>
        <div class="c-header__menu" id="primary-menu">
            <ul class="c-nav__list">
                <li><a href="/rooms">Rooms</a></li>
                <li><a href="/resources.php">Resources</a></li>
                <li><a href="/quiz.php">Quiz</a></li>
                <?php if (empty($faithguardNotFoundPage) && isset($faithguardIsAdmin) && $faithguardIsAdmin === true): ?>
                    <li><a href="/admin/policies">Policy editor</a></li>
                <?php endif; ?>
            </ul>
            <?php if (!\FaithGuard\Auth\Visitor::isAutomated() && empty($faithguardNotFoundPage)): ?>
            <div class="c-account__actions">
                <?php if ($isSignedIn): ?>
                    <a class="c-button c-button--secondary" href="/account/data">Your private data</a>
                    <form method="post" action="/auth?route=logout">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
                        <button class="c-button c-button--secondary" type="submit">Sign out</button>
                    </form>
                <?php else: ?>
                    <button class="c-button c-button--secondary" type="button" data-open-modal="login-modal">Sign in</button>
                    <button class="c-button c-button--primary" type="button" data-open-modal="register-modal">Create account</button>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </nav>
</header>
