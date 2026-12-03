<?php

require_once __DIR__ . '/../src/Auth/bootstrap.php';

use FaithGuard\Auth\Csrf;

Csrf::startSession();
faithguard_authenticated_user_id();

$pageTitle = isset($pageTitle) && is_string($pageTitle) ? $pageTitle : 'FaithGuard';
$pageDescription = isset($pageDescription) && is_string($pageDescription)
    ? $pageDescription
    : 'A Catholic learning companion for Scripture, study, and daily formation.';
$canonicalPath = isset($canonicalPath) && is_string($canonicalPath) ? $canonicalPath : '/';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></title>
    <meta name="description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
    <meta name="csrf-token" content="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= htmlspecialchars($pageTitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
    <meta property="og:description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
    <link rel="icon" href="/assets/uploads/favicon.ico">
    <link rel="stylesheet" href="/assets/css/tokens.css">
    <link rel="stylesheet" href="/assets/css/components.css">
    <link rel="stylesheet" href="/assets/css/site.css">
    <script src="/assets/js/application.js" defer></script>
</head>
