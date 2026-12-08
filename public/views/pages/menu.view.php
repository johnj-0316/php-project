<?php

// public/views/pages/menu.view.php
// Renders menu data prepared by ../logic/menu.php and shared public components.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>
    <?php require $publicRoot . '/components/header.php'; ?>

    <main class="site-main catalog-page">
        <section class="catalog-welcome">
            <h1>Welcome</h1>
        </section>

        <section class="product-grid">
            <?php foreach ($products as $product): ?>
                <?php require $publicRoot . '/components/product-card.php'; ?>
            <?php endforeach; ?>
        </section>
    </main>

    <?php require $publicRoot . '/components/footer.php'; ?>
</body>
</html>
