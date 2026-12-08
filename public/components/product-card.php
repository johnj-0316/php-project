<?php

// public/components/product-card.php
// Interacts with ../views/logic/menu.php, ../../src/services/menuService.php,
// ../assets/js/catalog.js, and ../assets/js/menuCart.js.
$isInCart = in_array((int) $product['id'], $cartProductIds, true);
$cartQuantity = $cartQuantities[(int) $product['id']] ?? 0;
?>
<article
    class="product-card"
    data-product-id="<?= (int) $product['id'] ?>"
    data-name="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>"
    data-category="<?= htmlspecialchars($product['category_name'] ?? 'Food', ENT_QUOTES, 'UTF-8') ?>"
    data-price="<?= htmlspecialchars((string) $product['price'], ENT_QUOTES, 'UTF-8') ?>"
    data-stock="<?= (int) $product['stock_quantity'] ?>"
    data-in-cart="<?= $isInCart ? 'true' : 'false' ?>"
>
    <img
        class="product-card__image"
        src="<?= htmlspecialchars($product['image_url'], ENT_QUOTES, 'UTF-8') ?>"
        alt="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>"
    >

    <div class="product-card__content">
        <p class="product-card__name">
            <?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>
        </p>

        <div class="product-card__meta">
            <div class="product-card__availability">
                <p class="product-card__category">
                    <?= htmlspecialchars($product['category_name'] ?? 'Food', ENT_QUOTES, 'UTF-8') ?>
                </p>
                <span class="product-card__availability-separator">&middot;</span>
                <p class="product-card__stock">
                    <?= (int) $product['stock_quantity'] ?> in stock
                </p>
            </div>

            <p class="product-card__description">
                <?= htmlspecialchars($product['description'] ?? '', ENT_QUOTES, 'UTF-8') ?>
            </p>

            <p class="product-card__price">
                $<?= number_format((float) $product['price'], 2) ?>
            </p>
        </div>

        <div class="product-card__footer">
            <?php if ($isInCart): ?>
                <div class="product-card__quantity-control">
                    <button type="button" data-change="-1">&minus;</button>
                    <span class="product-card__quantity-value"><?= $cartQuantity ?></span>
                    <button type="button" data-change="1">&plus;</button>
                </div>
            <?php else: ?>
                <button
                    class="product-card__add"
                    type="button"
                    data-product-id="<?= (int) $product['id'] ?>"
                >Add to order</button>
            <?php endif; ?>
        </div>
    </div>
</article>

