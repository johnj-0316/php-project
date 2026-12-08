<?php

// public/components/product-card.php
// Interacts with ../views/logic/menu.php, ../../src/services/menuService.php,
// ../assets/js/catalog.js, and ../assets/js/cart.js.
?>
<article class="product-card">
    <img
        class="product-card__image"
        src="<?= htmlspecialchars($product['image_url'], ENT_QUOTES, 'UTF-8') ?>"
        alt="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>"
    >

    <div class="product-card__content">
        <p class="product-card__category">
            <?= htmlspecialchars($product['category_name'] ?? 'Food', ENT_QUOTES, 'UTF-8') ?>
        </p>
        <h2 class="product-card__name">
            <?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>
        </h2>
        <p class="product-card__description">
            <?= htmlspecialchars($product['description'] ?? '', ENT_QUOTES, 'UTF-8') ?>
        </p>

        <div class="product-card__footer">
            <strong>$<?= number_format((float) $product['price'], 2) ?></strong>
            <button type="button">Add to order</button>
        </div>
    </div>
</article>

