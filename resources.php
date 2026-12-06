<?php

use FaithGuard\Auth\Csrf;
use FaithGuard\Database\ConnectionFactory;
use FaithGuard\Repository\ResourceRepository;

require_once __DIR__ . '/api/Auth/Csrf.php';
require_once __DIR__ . '/api/Database/ConnectionFactory.php';
require_once __DIR__ . '/api/Repository/ResourceRepository.php';

$query = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';
$category = isset($_GET['category']) && is_string($_GET['category']) ? trim($_GET['category']) : '';

try {
    $resourceRepository = new ResourceRepository(
        ConnectionFactory::fromConfig(Csrf::configuration())
    );
    $categories = $resourceRepository->categories();
    $resources = $resourceRepository->listResources($query, $category);
} catch (Throwable $exception) {
    error_log('FaithGuard could not load resources because the database is unavailable.');
    require __DIR__ . '/partials/service-unavailable.php';
    exit;
}

$pageTitle = 'Resources | FaithGuard';
$pageDescription = 'Browse FaithGuard guides for Scripture, doctrine, prayer, sacraments, and service.';
$canonicalPath = '/resources';
$breadcrumbs = [
    ['label' => 'Home', 'href' => '/'],
    ['label' => 'Resources', 'href' => '/resources'],
];

require __DIR__ . '/partials/head.php';
require __DIR__ . '/partials/header.php';
?>
<main id="main-content" tabindex="-1">
    <?php require __DIR__ . '/partials/breadcrumbs.php'; ?>
    <section class="c-pagesection c-resource" aria-labelledby="resources-title">
        <p class="c-eyebrow">Library</p>
        <h1 id="resources-title" class="c-resource__title">Resources</h1>
        <form class="c-resource__toolbar" method="get" action="/resources" role="search">
            <label class="u-visually-hidden" for="resource-query">Search resources</label>
            <input id="resource-query" class="c-resource__query" name="q" type="search" value="<?= htmlspecialchars($query, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" placeholder="Search resources">
            <label class="u-visually-hidden" for="resource-category">Filter by category</label>
            <select id="resource-category" name="category" class="c-resource__category">
                <option class="c-resource__option" value="">All categories</option>
                <?php if ($category !== '' && !in_array($category, $categories, true)): ?>
                    <option class="c-resource__option" value="<?= htmlspecialchars($category, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" selected>
                        <?= htmlspecialchars($category, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                    </option>
                <?php endif; ?>
                <?php foreach ($categories as $option): ?>
                    <option class="c-resource__option" value="<?= htmlspecialchars($option, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"<?= $category === $option ? ' selected' : '' ?>>
                        <?= htmlspecialchars($option, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button class="c-button c-button--primary" type="submit">Filter</button>
        </form>
        <div class="c-resource__grid">
            <?php if ($resources === []): ?>
                <div>
                    <p>No resources match those filters yet. Try a different search or category.</p>
                    <a class="c-button" href="/resources">Clear filters</a>
                </div>
            <?php else: ?>
                <?php foreach ($resources as $resource): ?>
                    <article class="c-resource__card">
                        <p class="c-eyebrow"><?= htmlspecialchars($resource['category'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
                        <h2><a href="/resources/<?= htmlspecialchars($resource['slug'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"><?= htmlspecialchars($resource['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></a></h2>
                        <p><?= htmlspecialchars($resource['summary'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
