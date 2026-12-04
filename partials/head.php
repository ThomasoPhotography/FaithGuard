<?php

require_once __DIR__ . '/../api/init.php';
require_once __DIR__ . '/../api/Seo/SiteUrls.php';

use FaithGuard\Auth\Csrf;
use FaithGuard\Seo\SiteUrls;

Csrf::startSession();
if (
    (!isset($faithguardSessionValidated) || $faithguardSessionValidated !== true)
    && (!isset($faithguardSessionValidationUnavailable) || $faithguardSessionValidationUnavailable !== true)
) {
    try {
        faithguard_authenticated_user_id();
        $faithguardSessionValidated = true;
    } catch (PDOException $exception) {
        error_log('FaithGuard could not validate the current session because the database is unavailable.');
        $faithguardSessionValidationUnavailable = true;
        http_response_code(503);
    }
}

$configuration = Csrf::configuration();
$pageTitle = isset($pageTitle) && is_string($pageTitle) ? $pageTitle : 'FaithGuard';
$pageDescription = isset($pageDescription) && is_string($pageDescription)
    ? $pageDescription
    : 'A Catholic learning companion for Scripture, study, and daily formation.';
$canonicalPath = isset($canonicalPath) && is_string($canonicalPath) ? $canonicalPath : '/';
$publicPaths = [
    '/',
    '/rooms',
    '/rooms/sacred-scripture',
    '/rooms/the-sacraments',
    '/rooms/prayer-and-devotion',
    '/rooms/church-teaching',
    '/rooms/the-saints',
    '/rooms/liturgy-and-seasons',
    '/rooms/moral-life',
    '/rooms/community-and-mission',
    '/resources',
    '/legal/privacy',
    '/legal/cookies',
    '/legal/terms',
];
$pageIndexable = Csrf::indexingEnabled($configuration)
    && in_array($canonicalPath, $publicPaths, true)
    && http_response_code() < 400;
$canonicalUrl = SiteUrls::absolute($configuration, $canonicalPath);
if (!$pageIndexable && !headers_sent()) {
    header('X-Robots-Tag: noindex, nofollow');
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php if (!$pageIndexable): ?>
    <meta name="robots" content="noindex, nofollow">
    <?php endif; ?>
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></title>
    <meta name="description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
    <link rel="canonical" href="<?= htmlspecialchars($canonicalUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
    <meta name="csrf-token" content="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="FaithGuard">
    <meta property="og:title" content="<?= htmlspecialchars($pageTitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
    <meta property="og:description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
    <meta property="og:url" content="<?= htmlspecialchars($canonicalUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
    <link rel="icon" href="/assets/uploads/favicon.ico">
    <link rel="stylesheet" href="/assets/vendor/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/css/tokens.css">
    <link rel="stylesheet" href="/assets/css/components.css">
    <link rel="stylesheet" href="/assets/css/site.css">
    <script src="/assets/js/application.js" defer></script>
</head>
