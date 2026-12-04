<?php
$query = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';
$category = isset($_GET['category']) && is_string($_GET['category']) ? trim($_GET['category']) : '';

$resources = [
    ['title' => 'Lectio Divina Guide', 'category' => 'Prayer', 'description' => 'A simple rhythm for reading Scripture slowly and prayerfully.'],
    ['title' => 'Creed Study Outline', 'category' => 'Doctrine', 'description' => 'An introduction to the structure and meaning of the Nicene Creed.'],
    ['title' => 'Sacrament Overview', 'category' => 'Sacraments', 'description' => 'A concise guide to the signs and grace of the seven sacraments.'],
    ['title' => 'Daily Examen', 'category' => 'Prayer', 'description' => 'A short evening practice of gratitude, attention, and renewed intention.'],
    ['title' => 'Works of Mercy', 'category' => 'Service', 'description' => 'Practical prompts for corporal and spiritual mercy in daily life.'],
];

$filteredResources = array_values(array_filter($resources, function (array $resource) use ($query, $category): bool {
    $matchesCategory = $category === '' || $resource['category'] === $category;
    $haystack = strtolower($resource['title'] . ' ' . $resource['category'] . ' ' . $resource['description']);
    $matchesQuery = $query === '' || strpos($haystack, strtolower($query)) !== false;
    return $matchesCategory && $matchesQuery;
}));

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
    <section class="c-page-section" aria-labelledby="resources-title">
        <p class="c-eyebrow">Library</p>
        <h1 id="resources-title">Resources</h1>
        <form class="c-resource-toolbar" method="get" action="/resources" role="search">
            <label class="c-visually-hidden" for="resource-query">Search resources</label>
            <input id="resource-query" name="q" type="search" value="<?= htmlspecialchars($query, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" placeholder="Search resources">
            <label class="c-visually-hidden" for="resource-category">Filter by category</label>
            <select id="resource-category" name="category">
                <option value="">All categories</option>
                <?php foreach (['Prayer', 'Doctrine', 'Sacraments', 'Service'] as $option): ?>
                    <option value="<?= htmlspecialchars($option, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"<?= $category === $option ? ' selected' : '' ?>>
                        <?= htmlspecialchars($option, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button class="c-button c-button--primary" type="submit">Filter</button>
        </form>
        <div class="c-resource-grid">
            <?php if ($filteredResources === []): ?>
                <p>No resources match that search.</p>
            <?php else: ?>
                <?php foreach ($filteredResources as $resource): ?>
                    <article class="c-resource-card">
                        <p class="c-eyebrow"><?= htmlspecialchars($resource['category'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
                        <h2><?= htmlspecialchars($resource['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h2>
                        <p><?= htmlspecialchars($resource['description'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
