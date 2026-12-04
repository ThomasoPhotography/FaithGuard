<?php

use FaithGuard\Auth\Csrf;
use FaithGuard\Database\ConnectionFactory;
use FaithGuard\Repository\PermissionRepository;
use FaithGuard\Repository\PolicyRepository;

require_once __DIR__ . '/api/init.php';
require_once __DIR__ . '/api/Repository/PermissionRepository.php';
require_once __DIR__ . '/api/Repository/PolicyRepository.php';

Csrf::startSession();
$userId = null;
$canPublish = false;
$configuration = Csrf::configuration();
$pdo = null;
$publishMessage = '';
$publishStatus = null;
$policyStoreUnavailable = false;
$publishedPolicies = [];
$policySlugs = [
    'privacy' => 'Privacy Policy',
    'cookies' => 'Cookie Policy',
    'terms' => 'Terms of Use',
];

try {
    $userId = faithguard_authenticated_user_id();
    if ($userId !== null) {
        $pdo = ConnectionFactory::fromConfig($configuration);
        $permissions = new PermissionRepository($pdo);
        $canPublish = $permissions->hasPermission($userId, 'policy.publish');
    }
    $faithguardSessionValidated = true;
} catch (PDOException $exception) {
    error_log('FaithGuard could not validate policy-editor access because the database is unavailable.');
    $faithguardSessionValidationUnavailable = true;
    $policyStoreUnavailable = true;
    http_response_code(503);
}

if ($policyStoreUnavailable) {
    http_response_code(503);
} elseif ($userId === null || !$canPublish) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Csrf::verify(isset($_POST['csrf_token']) ? $_POST['csrf_token'] : null)) {
        $publishStatus = 403;
        $publishMessage = 'The request could not be verified.';
    } else {
        $slug = isset($_POST['slug']) && is_string($_POST['slug']) ? $_POST['slug'] : '';
        $title = isset($_POST['title']) && is_string($_POST['title']) ? trim($_POST['title']) : '';
        $body = isset($_POST['body']) && is_string($_POST['body']) ? trim($_POST['body']) : '';
        if (
            !array_key_exists($slug, $policySlugs)
            || $title === ''
            || strlen($title) > 200
            || $body === ''
            || strlen($body) > 50000
        ) {
            $publishStatus = 422;
            $publishMessage = 'Choose a policy and provide a title and body within the allowed limits.';
        } else {
            $policyRepository = new PolicyRepository($pdo, $permissions);
            try {
                $policyRepository->publish($userId, $slug, $title, $body);
                $publishStatus = 201;
                $publishMessage = 'A new immutable policy version has been published.';
            } catch (PDOException $exception) {
                error_log('FaithGuard policy publishing failed because the database is unavailable.');
                $publishStatus = 503;
                $publishMessage = 'Policy publishing is temporarily unavailable. Please try again later.';
                $policyStoreUnavailable = true;
            } catch (RuntimeException $exception) {
                $publishStatus = 403;
                $publishMessage = 'Your account does not have permission to publish policies.';
            }
        }
    }

    if ($publishStatus !== null) {
        http_response_code($publishStatus);
    }
} elseif ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    header('Allow: GET, POST');
}

if ($userId !== null && $canPublish && !$policyStoreUnavailable) {
    try {
        $policyRepository = new PolicyRepository($pdo, $permissions);
        foreach (array_keys($policySlugs) as $slug) {
            $publishedPolicies[$slug] = $policyRepository->latestPublished($slug);
        }
    } catch (PDOException $exception) {
        error_log('FaithGuard could not load published policy versions.');
        http_response_code(503);
        $policyStoreUnavailable = true;
    }
}

$pageTitle = 'Policy editor | FaithGuard';
$pageDescription = 'FaithGuard policy publishing access.';
$canonicalPath = '/admin/policies';
$faithguardIsAdmin = $canPublish;
$breadcrumbs = [
    ['label' => 'Home', 'href' => '/'],
    ['label' => 'Policy editor', 'href' => '/admin/policies'],
];

require __DIR__ . '/partials/head.php';
require __DIR__ . '/partials/header.php';
?>
<main id="main-content" tabindex="-1">
    <?php require __DIR__ . '/partials/breadcrumbs.php'; ?>
    <section class="c-hero" aria-labelledby="policy-editor-title">
        <div class="c-hero__copy">
            <p class="c-eyebrow">Policies</p>
            <h1 id="policy-editor-title">Policy editor</h1>
            <?php if ($policyStoreUnavailable): ?>
                <p class="c-alert" role="alert">Policy access is temporarily unavailable. Please try again later.</p>
            <?php elseif ($userId === null): ?>
                <p>Sign in with an authorised publishing account to continue.</p>
            <?php elseif (!$canPublish): ?>
                <p>Your account does not have permission to publish policies.</p>
            <?php else: ?>
                <p>Policy publishing is managed as a new immutable version for each change.</p>
                <?php if ($policyStoreUnavailable): ?>
                    <p class="c-alert" role="alert">Policy storage is temporarily unavailable. No changes were made.</p>
                <?php else: ?>
                <?php if ($publishMessage !== ''): ?>
                    <p class="c-alert" role="<?= $publishStatus === 201 ? 'status' : 'alert' ?>">
                        <?= htmlspecialchars($publishMessage, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                    </p>
                <?php endif; ?>
                <form method="post" action="/admin/policies">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
                    <label for="policy-slug">Policy</label>
                    <select id="policy-slug" name="slug" required>
                        <?php foreach ($policySlugs as $slug => $label): ?>
                            <option value="<?= htmlspecialchars($slug, ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <label for="policy-title">Version title</label>
                    <input id="policy-title" name="title" type="text" maxlength="200" required>
                    <label for="policy-body">Policy text</label>
                    <textarea id="policy-body" name="body" maxlength="50000" required></textarea>
                    <button class="c-button c-button--primary" type="submit">Publish new version</button>
                </form>
                <h2>Latest published versions</h2>
                <?php foreach ($policySlugs as $slug => $label): ?>
                    <?php $policy = $publishedPolicies[$slug]; ?>
                    <article>
                        <h3><?= htmlspecialchars($label, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h3>
                        <?php if ($policy === null): ?>
                            <p>No version has been published.</p>
                        <?php else: ?>
                            <p>Version <?= (int) $policy['version'] ?> — <?= htmlspecialchars($policy['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
                            <p><?= nl2br(htmlspecialchars($policy['body'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')) ?></p>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </section>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
