<?php

use FaithGuard\Auth\Csrf;
use FaithGuard\Database\ConnectionFactory;
use FaithGuard\Repository\EncryptedDataRepository;
use FaithGuard\Security\EncryptedField;

require_once __DIR__ . '/src/Auth/bootstrap.php';
require_once __DIR__ . '/src/Repository/EncryptedDataRepository.php';
require_once __DIR__ . '/src/Security/EncryptedField.php';

Csrf::applyTransportSecurityHeaders();
header('X-Robots-Tag: noindex, nofollow');
$configuration = Csrf::configuration();
Csrf::startSession($configuration);
$method = isset($_SERVER['REQUEST_METHOD']) && is_string($_SERVER['REQUEST_METHOD'])
    ? strtoupper($_SERVER['REQUEST_METHOD'])
    : 'GET';

if (!in_array($method, ['GET', 'POST'], true)) {
    http_response_code(405);
    header('Allow: GET, POST');
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Method not allowed.';
    exit;
}

if (
    $method === 'POST'
    && !Csrf::verify(isset($_POST['csrf_token']) ? $_POST['csrf_token'] : null)
) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'The request could not be verified.';
    exit;
}

try {
    $userId = faithguard_authenticated_user_id();
} catch (PDOException $exception) {
    error_log('FaithGuard could not validate the member session because the database is unavailable.');
    http_response_code(503);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Private data is temporarily unavailable. Please try again later.';
    exit;
}
$faithguardSessionValidated = true;
if ($userId === null) {
    http_response_code(401);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Sign in to manage your private data.';
    exit;
}

if ($method === 'POST') {
    $action = isset($_POST['action']) && is_string($_POST['action']) ? $_POST['action'] : '';
    if (!in_array($action, ['export', 'erase'], true)) {
        http_response_code(422);
        header('Content-Type: text/plain; charset=utf-8');
        echo 'Choose a valid private-data action.';
        exit;
    }
    if ($action === 'erase' && (!isset($_POST['confirm_erase']) || $_POST['confirm_erase'] !== '1')) {
        http_response_code(422);
        header('Content-Type: text/plain; charset=utf-8');
        echo 'Confirm deletion of your private growth data and notes.';
        exit;
    }

    try {
        $dataKey = isset($configuration['security']['data_key']) && is_string($configuration['security']['data_key'])
            ? $configuration['security']['data_key']
            : '';
        $pdo = ConnectionFactory::fromConfig($configuration);
        $repository = new EncryptedDataRepository($pdo, new EncryptedField($dataKey));

        if ($action === 'export') {
            $payload = json_encode(
                $repository->exportForUser($userId),
                JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
            );
            header('Content-Type: application/json; charset=utf-8');
            header('Content-Disposition: attachment; filename="faithguard-private-data.json"');
            header('Cache-Control: no-store, private');
            echo $payload;
            exit;
        }

        $repository->eraseForUser($userId);
        $_SESSION['private_data_message'] = 'Your private growth data, questionnaire results, and notes were erased.';
        header('Location: /account/data', true, 303);
        exit;
    } catch (PDOException $exception) {
        error_log('FaithGuard private-data request failed because the database is unavailable.');
        http_response_code(503);
        header('Content-Type: text/plain; charset=utf-8');
        echo 'Private data is temporarily unavailable. Please try again later.';
        exit;
    } catch (InvalidArgumentException | RuntimeException | JsonException $exception) {
        error_log('FaithGuard private-data request could not be completed.');
        http_response_code(500);
        header('Content-Type: text/plain; charset=utf-8');
        echo 'The private-data request could not be completed.';
        exit;
    }
}

$pageTitle = 'Your private data | FaithGuard';
$pageDescription = 'Export or erase your private FaithGuard growth data and notes.';
$canonicalPath = '/account/data';
$breadcrumbs = [
    ['label' => 'Home', 'href' => '/'],
    ['label' => 'Your private data', 'href' => '/account/data'],
];
$privateDataMessage = isset($_SESSION['private_data_message']) && is_string($_SESSION['private_data_message'])
    ? $_SESSION['private_data_message']
    : '';
unset($_SESSION['private_data_message']);

require __DIR__ . '/partials/head.php';
require __DIR__ . '/partials/header.php';
?>
<main id="main-content" tabindex="-1">
    <?php require __DIR__ . '/partials/breadcrumbs.php'; ?>
    <section class="c-legal-prose" aria-labelledby="private-data-title">
        <h1 id="private-data-title">Your private data</h1>
        <p>Growth answers, questionnaire results, and notes are encrypted at rest and are private to your account.</p>
        <?php if ($privateDataMessage !== ''): ?>
            <p class="c-alert" role="status"><?= htmlspecialchars($privateDataMessage, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
        <?php endif; ?>
        <form method="post" action="/account/data">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
            <input type="hidden" name="action" value="export">
            <button class="c-button c-button--primary" type="submit">Download my private data</button>
        </form>
        <h2>Erase private data</h2>
        <p>This permanently removes your growth answers, questionnaire results, and notes. It does not delete your account.</p>
        <form method="post" action="/account/data">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
            <input type="hidden" name="action" value="erase">
            <label>
                <input type="checkbox" name="confirm_erase" value="1" required>
                I understand this deletion cannot be undone.
            </label>
            <button class="c-button c-button--secondary" type="submit">Erase my private data</button>
        </form>
    </section>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
