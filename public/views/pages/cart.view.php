<?php

// public/views/pages/cart.view.php
// Renders cart data prepared by ../logic/cart.php and shared public components.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/assets/css/app.css">
    <script src="/assets/js/cart.js" defer></script>
</head>
<body>
    <?php require $publicRoot . '/components/authenticated-header.php'; ?>

    <main class="site-main cart-page">
        <h2>Cart</h2>

        <div class="cart-layout">
            <section class="cart-list">
                <?php foreach ($cartItems as $cartItem): ?>
                    <?php require $publicRoot . '/components/cart-item.php'; ?>
                <?php endforeach; ?>
            </section>

            <aside class="cart-summary">
            </aside>
        </div>
    </main>

    <?php require $publicRoot . '/components/footer.php'; ?>
</body>
</html>
