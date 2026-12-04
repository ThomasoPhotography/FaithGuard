<?php

use FaithGuard\Auth\Csrf;

require_once __DIR__ . '/src/Auth/bootstrap.php';

Csrf::startSession();
$authStoreUnavailable = false;
try {
    $userId = faithguard_authenticated_user_id();
    $faithguardSessionValidated = true;
} catch (PDOException $exception) {
    error_log('FaithGuard could not validate quiz access because the database is unavailable.');
    $userId = null;
    $authStoreUnavailable = true;
    $faithguardSessionValidationUnavailable = true;
    http_response_code(503);
}
$quizSubmitted = false;
$quizFailed = false;

if ($userId !== null && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrfValid = Csrf::verify(isset($_POST['csrf_token']) ? $_POST['csrf_token'] : null);
    $intent = isset($_POST['intent']) && is_string($_POST['intent']) ? $_POST['intent'] : '';
    $quizSubmitted = $csrfValid && in_array($intent, ['scripture', 'prayer', 'study'], true);
    $quizFailed = !$quizSubmitted;
}

if ($authStoreUnavailable) {
    http_response_code(503);
} elseif ($userId === null) {
    header('Location: /?login=1', true, 302);
    exit;
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && !$quizSubmitted) {
    http_response_code(403);
}

$pageTitle = 'Quiz | FaithGuard';
$pageDescription = 'FaithGuard quiz access.';
$canonicalPath = '/quiz';
$breadcrumbs = [
    ['label' => 'Home', 'href' => '/'],
    ['label' => 'Quiz', 'href' => '/quiz'],
];

require __DIR__ . '/partials/head.php';
require __DIR__ . '/partials/header.php';
?>
<main id="main-content" tabindex="-1">
    <?php require __DIR__ . '/partials/breadcrumbs.php'; ?>
    <section class="c-hero" aria-labelledby="quiz-title">
        <div class="c-hero__copy">
            <p class="c-eyebrow">Quiz</p>
            <?php if ($authStoreUnavailable): ?>
                <h1 id="quiz-title">Quiz temporarily unavailable</h1>
                <p>We could not verify your membership. Please try again later.</p>
            <?php elseif ($userId === null): ?>
                <h1 id="quiz-title">Sign in to continue</h1>
                <p>The quiz is available to signed-in members.</p>
            <?php else: ?>
                <h1 id="quiz-title">Quiz</h1>
                            <p>Answer at your own pace. This quiz is private to signed-in members.</p>
                            <?php if ($quizSubmitted): ?>
                                <div class="c-alert" data-state="success" role="status">Your choice is private and has not been shared.</div>
                            <?php elseif ($quizFailed): ?>
                                <div class="c-alert" role="alert">Choose a valid option and try again. Nothing was submitted.</div>
                            <?php endif; ?>
                            <form class="c-quiz" method="post" action="/quiz.php">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
                                <fieldset>
                                    <legend>How would you like to begin today's formation?</legend>
                                    <label><input type="radio" name="intent" value="scripture" required> Read Scripture</label>
                                    <label><input type="radio" name="intent" value="prayer" required> Pray</label>
                                    <label><input type="radio" name="intent" value="study" required> Study doctrine</label>
                                </fieldset>
                                <button class="c-button c-button--primary" type="submit">Continue</button>
                            </form>
            <?php endif; ?>
        </div>
    </section>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
