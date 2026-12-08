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
        <a class="cart-to-menu" href="/views/logic/menu.php">Back to menu</a>

        <div class="cart-layout">
            <section class="cart-list" data-debounce-ms="<?= cartConfig()['quantity_debounce_ms'] ?>">
                <?php foreach ($cartItems as $cartItem): ?>
                    <?php require $publicRoot . '/components/cart-item.php'; ?>
                <?php endforeach; ?>
            </section>

            <aside class="cart-summary">
                <section class="cart-summary__box checkout-summary" data-tax-rate="<?= cartConfig()['tax_rate'] ?>">
                    <h2>Checkout Summary</h2>
                    <hr>

                    <div class="checkout-summary__items">
                        <?php foreach ($checkoutItems as $checkoutItem): ?>
                            <div class="checkout-summary__item" data-product-id="<?= $checkoutItem['product_id'] ?>">
                                <p class="checkout-summary__item-label">
                                    <?= htmlspecialchars($checkoutItem['name'], ENT_QUOTES, 'UTF-8') ?>
                                    &times; <span><?= $checkoutItem['quantity'] ?></span>
                                </p>
                                <p class="checkout-summary__item-price">$<?= $checkoutItem['line_total'] ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <hr>

                    <dl class="checkout-summary__totals">
                        <div>
                            <dt>Items</dt>
                            <dd class="checkout-summary__items-total">$<?= $checkoutSummary['items'] ?></dd>
                        </div>
                        <div>
                            <dt>Tax (<?= cartConfig()['tax_rate'] * 100 ?>%)</dt>
                            <dd class="checkout-summary__tax-total">$<?= $checkoutSummary['tax'] ?></dd>
                        </div>
                        <div class="checkout-summary__total">
                            <dt>Total</dt>
                            <dd class="checkout-summary__grand-total">$<?= $checkoutSummary['total'] ?></dd>
                        </div>
                    </dl>
                </section>
                <button class="cart-summary__box cart-summary__place-order" type="button">
                    Place Order
                </button>
            </aside>
        </div>
    </main>

    <?php require $publicRoot . '/components/footer.php'; ?>
</body>
</html>
