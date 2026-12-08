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
    <?php if ($currentUser !== null): ?>
        <?php require $publicRoot . '/components/authenticated-header.php'; ?>
    <?php else: ?>
        <?php require $publicRoot . '/components/header.php'; ?>
    <?php endif; ?>

    <main class="site-main catalog-page">
        <div class="menu-layout">
            <aside class="menu-filters">
                <form class="filter-form" action="" method="get">
                    <h2>Filters</h2>

                    <div class="filter-group">
                        <h3>Tags</h3>

                        <div class="filter-group__fields">
                            <label><input type="checkbox" name="tags[]" value="main-dishes"> Main Dishes</label>
                            <label><input type="checkbox" name="tags[]" value="sides-soups"> Sides &amp; Soups</label>
                            <label><input type="checkbox" name="tags[]" value="breakfast"> Breakfast</label>
                            <label><input type="checkbox" name="tags[]" value="desserts"> Desserts</label>
                            <label><input type="checkbox" name="tags[]" value="drinks"> Drinks</label>
                        </div>
                    </div>

                    <div class="filter-group">
                        <h3>Price range</h3>

                        <div class="filter-group__fields">
                            <label for="minimum-price">Minimum</label>
                            <input
                                id="minimum-price"
                                name="minimum_price"
                                type="number"
                                min="0"
                                step="0.01"
                                placeholder="$0.00"
                            >

                            <label for="maximum-price">Maximum</label>
                            <input
                                id="maximum-price"
                                name="maximum_price"
                                type="number"
                                min="0"
                                step="0.01"
                                placeholder="$50.00"
                            >
                        </div>
                    </div>

                    <div class="filter-group">
                        <h3>Cart status</h3>

                        <div class="filter-group__fields">
                            <label><input type="radio" name="cart_status" value="in-cart"> In cart</label>
                            <label><input type="radio" name="cart_status" value="not-in-cart"> Not in cart</label>
                        </div>
                    </div>
                </form>
            </aside>

            <div class="menu-right">
                <div class="menu-toolbar">
                    <form class="menu-search" action="" method="get">
                        <input
                            id="menu-search"
                            name="search"
                            type="search"
                            placeholder="Search foods"
                        >
                    </form>

                    <div class="menu-toolbar__actions">
                        <button type="button">Sort</button>
                        <a class="menu-toolbar__clear" href="/views/logic/menu.php">Clear filters</a>
                    </div>
                </div>

                <section class="product-grid">
                    <?php foreach ($products as $product): ?>
                        <?php require $publicRoot . '/components/product-card.php'; ?>
                    <?php endforeach; ?>
                </section>
            </div>
        </div>
    </main>

    <?php require $publicRoot . '/components/footer.php'; ?>
</body>
</html>
