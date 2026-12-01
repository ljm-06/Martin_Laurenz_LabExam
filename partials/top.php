<?php
/*
 * partials/top.php
 * Opens the page: <head>, the navy brand panel, and the form column.
 * Expects $title (browser tab) to be set by the page that includes it.
 */
$pageNotice = take_flash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($title ?? 'KeySpace') ?> · KeySpace</title>
    <link rel="icon" type="image/svg+xml" href="assets/img/keyspace-logo.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/keyspace.css">
    <script src="assets/js/keyspace.js" defer></script>
</head>
<body>
<div class="shell">
    <aside class="brand-panel" aria-label="KeySpace">
        <a class="brand" href="login.php">
            <img src="assets/img/keyspace-logo.svg" alt="" width="48" height="48">
            <span>KeySpace</span>
        </a>

        <div class="brand-panel__copy">
            <p class="pill"><span class="pill__dot"></span>Private by design</p>
            <h2 class="brand-panel__title">Your digital space starts here.</h2>
            <p class="brand-panel__lead">A secure place for what matters most.</p>
        </div>

        <p class="brand-panel__foot">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l7 3v5.5c0 4.4-3 8.3-7 9.5-4-1.2-7-5.1-7-9.5V6l7-3z"/><path d="M9 12l2 2 4-4"/></svg>
            Protected access
        </p>
    </aside>

    <main class="form-panel">
        <div class="form-wrap">
<?php if ($pageNotice): ?>
            <?= notice($pageNotice['kind'], $pageNotice['message']) ?>
<?php endif; ?>
