<?php

// public/components/cart-item.php
// Interacts with ../views/logic/cart.php and ../assets/js/cart.js.
?>
<article class="cart-item">
    <img
        class="cart-item__image"
        src="<?= htmlspecialchars($cartItem['image_url'], ENT_QUOTES, 'UTF-8') ?>"
        alt="<?= htmlspecialchars($cartItem['name'], ENT_QUOTES, 'UTF-8') ?>"
    >

    <div class="cart-item__identity">
        <p class="cart-item__name">
            <?= htmlspecialchars($cartItem['name'], ENT_QUOTES, 'UTF-8') ?>
        </p>
        <p class="cart-item__category">
            <?= htmlspecialchars($cartItem['category_name'], ENT_QUOTES, 'UTF-8') ?>
        </p>
        <p class="cart-item__price">
            $<?= number_format((float) $cartItem['price'], 2) ?>
        </p>
    </div>

    <div class="cart-item__details">
        <div class="cart-item__quantity">
            <button class="cart-item__quantity-button" type="button">&plus;</button>
            <span class="cart-item__amount"><?= (int) $cartItem['quantity'] ?></span>
            <button class="cart-item__quantity-button" type="button">&minus;</button>
        </div>
    </div>
</article>

