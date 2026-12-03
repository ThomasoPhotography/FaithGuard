<?php
$breadcrumbs = isset($breadcrumbs) && is_array($breadcrumbs) ? $breadcrumbs : [['label' => 'Home', 'href' => '/']];
?>
<nav class="c-breadcrumbs" aria-label="Breadcrumb">
    <ol>
        <?php foreach ($breadcrumbs as $index => $breadcrumb):
            $label = isset($breadcrumb['label']) ? $breadcrumb['label'] : '';
            $href = isset($breadcrumb['href']) ? $breadcrumb['href'] : '';
            $isLast = $index === count($breadcrumbs) - 1;
        ?>
            <?php if ($isLast): ?>
                <li aria-current="page"><?= htmlspecialchars($label, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></li>
            <?php else: ?>
                <li><a href="<?= htmlspecialchars($href, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"><?= htmlspecialchars($label, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></a></li>
            <?php endif; ?>
        <?php endforeach; ?>
    </ol>
</nav>
