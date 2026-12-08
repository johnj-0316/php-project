<?php

// public/views/pages/orders.view.php
// Renders order cards prepared by ../logic/orders.php.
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
    <?php require $publicRoot . '/components/authenticated-header.php'; ?>

    <main class="site-main orders-page">
        <div class="orders-page__heading">
            <a class="cart-to-menu" href="/views/logic/menu.php">Back to menu</a>
        </div>

        <?php if ($orders === []): ?>
            <?php $emptyStateHidden = false; ?>
            <?php require $publicRoot . '/components/empty.php'; ?>
        <?php else: ?>
            <section class="orders-grid">
                <?php foreach ($orders as $order): ?>
                    <?php require $publicRoot . '/components/order-card.php'; ?>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </main>

    <?php require $publicRoot . '/components/footer.php'; ?>
</body>
</html>
