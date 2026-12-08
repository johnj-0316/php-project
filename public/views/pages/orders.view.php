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
    <link rel="stylesheet" href="<?= htmlspecialchars(assetUrl($publicRoot, '/assets/css/app.css'), ENT_QUOTES, 'UTF-8') ?>">
</head>
<body>
    <?php require $publicRoot . '/components/authenticated-header.php'; ?>

    <main class="site-main orders-page">
        <div class="orders-page__heading">
            <a class="cart-to-menu" href="/views/logic/menu.php">Back to menu</a>
        </div>

        <?php if ($orders === []): ?>
            <p class="orders-empty">You have not placed an order yet.</p>
        <?php else: ?>
            <section class="orders-grid">
                <?php foreach ($orders as $order): ?>
                    <article class="order-card">
                        <div class="order-card__heading">
                            <h2>#<?= $order['id'] ?></h2>
                            <p class="order-card__date">
                                <?= htmlspecialchars(
                                    date('M j, Y', strtotime($order['created_at'])),
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </p>
                        </div>

                        <p class="order-card__summary">
                            $<?= number_format((float) $order['total_price'], 2) ?>
                            for <?= $order['item_count'] ?> items
                        </p>

                        <div class="order-card__items">
                            <ul>
                                <?php foreach ($order['items'] as $item): ?>
                                    <li>
                                        <span><?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?></span>
                                        <span>&times; <?= (int) $item['quantity'] ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </main>

    <?php require $publicRoot . '/components/footer.php'; ?>
</body>
</html>
