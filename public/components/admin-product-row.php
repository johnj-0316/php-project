<?php

// public/components/admin-product-row.php
// Renders one editable product row on admin/products.view.php.
// Expects $product and $categories from ../views/logic/admin/products.php.
// Interacts with ../assets/js/admin-products.js.

// escape everything once so the markup below stays short
$productId = (int) $product['id'];
$categoryId = (int) $product['category_id'];
$stockQuantity = (int) $product['stock_quantity'];
$name = htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8');
$description = htmlspecialchars((string) $product['description'], ENT_QUOTES, 'UTF-8');
$price = htmlspecialchars((string) $product['price'], ENT_QUOTES, 'UTF-8');
$imageUrl = htmlspecialchars((string) $product['image_url'], ENT_QUOTES, 'UTF-8');
$fieldId = "product-{$productId}";
?>
<article class="admin-product" data-product-id="<?= $productId ?>">
    <div class="admin-product__row">
        <img class="admin-product__image" src="<?= $imageUrl ?>" alt="<?= $name ?>">

        <p class="admin-product__name"><?= $name . " · $" . $price ?></p>

        <div class="admin-product__stock">
            <button type="button" data-change="-1" title="Reduce stock">&minus;</button>
            <span class="admin-product__stock-value"><?= $stockQuantity ?></span>
            <button type="button" data-change="1" title="Add stock">&plus;</button>
        </div>

        <div class="admin-product__actions">
            <button class="admin-product__edit" type="button" title="Edit product">
                <i class="fa-solid fa-pencil"></i>
            </button>
            <button class="admin-product__delete" type="button" title="Delete product">
                <i class="fa-solid fa-trash"></i>
            </button>
        </div>
    </div>

    <form class="admin-product__details" hidden>
        <input type="hidden" name="product_id" value="<?= $productId ?>">

        <div class="form-field">
            <label for="<?= $fieldId ?>-name">Name</label>
            <input
                id="<?= $fieldId ?>-name"
                name="name"
                type="text"
                maxlength="150"
                value="<?= $name ?>"
                required
            >
        </div>

        <div class="form-field">
            <label for="<?= $fieldId ?>-category">Category</label>
            <select id="<?= $fieldId ?>-category" name="category_id" required>
                <?php foreach ($categories as $category): ?>
                    <?php $optionId = (int) $category['id']; ?>
                    <option value="<?= $optionId ?>" <?= $optionId === $categoryId ? 'selected' : '' ?>>
                        <?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-field admin-product__description-field">
            <label for="<?= $fieldId ?>-description">Description</label>
            <textarea id="<?= $fieldId ?>-description" name="description" rows="3"><?= $description ?></textarea>
        </div>

        <div class="form-field">
            <label for="<?= $fieldId ?>-price">Price</label>
            <input
                id="<?= $fieldId ?>-price"
                name="price"
                type="number"
                min="0"
                step="0.01"
                value="<?= $price ?>"
                required
            >
        </div>

        <div class="form-field">
            <label for="<?= $fieldId ?>-stock">Stock</label>
            <input
                id="<?= $fieldId ?>-stock"
                name="stock_quantity"
                type="number"
                min="0"
                step="1"
                value="<?= $stockQuantity ?>"
                required
            >
        </div>

        <div class="form-field admin-product__image-field">
            <label for="<?= $fieldId ?>-image">Image URL</label>
            <input
                id="<?= $fieldId ?>-image"
                name="image_url"
                type="url"
                value="<?= $imageUrl ?>"
            >
        </div>

        <button class="admin-product__save" type="submit">Save</button>
    </form>
</article>
