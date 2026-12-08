<?php

// public/views/pages/index.view.php
// Renders the landing page prepared by public/index.php with shared components.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <?php require $publicRoot . '/components/fontawesome.php'; ?>
    <?php require $publicRoot . '/components/favicon.php'; ?>
    <link rel="stylesheet" href="<?= htmlspecialchars(assetUrl($publicRoot, '/assets/css/app.css'), ENT_QUOTES, 'UTF-8') ?>">
</head>
<body>
    <?php require $publicRoot . '/components/header.php'; ?>

    <main class="site-main landing">
        <div class="landing__text">
            <h1>i'm hungry</h1>
            <p class="landing__caption">let's look at some food</p>
        </div>

        <img
            class="landing__image"
            src="<?= htmlspecialchars(assetUrl($publicRoot, '/assets/landing.gif'), ENT_QUOTES, 'UTF-8') ?>"
            alt=""
        >
    </main>

    <?php require $publicRoot . '/components/footer.php'; ?>
</body>
</html>
