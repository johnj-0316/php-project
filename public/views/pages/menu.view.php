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
    <?php require $publicRoot . '/components/fontawesome.php'; ?>
    <link rel="stylesheet" href="<?= htmlspecialchars(assetUrl($publicRoot, '/assets/css/app.css'), ENT_QUOTES, 'UTF-8') ?>">
    <script src="<?= htmlspecialchars(assetUrl($publicRoot, '/assets/js/catalog.js'), ENT_QUOTES, 'UTF-8') ?>" defer></script>
    <script src="<?= htmlspecialchars(assetUrl($publicRoot, '/assets/js/menuCart.js'), ENT_QUOTES, 'UTF-8') ?>" defer></script>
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
                            value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>"
                            maxlength="<?= menuConfig()['search_max_length'] ?>"
                            data-debounce-ms="<?= menuConfig()['search_debounce_ms'] ?>"
                        >
                    </form>

                    <div class="menu-toolbar__actions">
                        <button
                            class="menu-sort-direction"
                            type="button"
                            data-direction="asc"
                            title="Ascending"
                        >
                            <i class="fa-solid fa-arrow-up-short-wide"></i>
                        </button>
                        <select class="menu-sort" name="sort_by">
                            <option value="name">Name</option>
                            <option value="price">Price</option>
                            <option value="stock">Stock</option>
                            <option value="category">Category</option>
                        </select>
                        <a class="menu-toolbar__clear" href="/views/logic/menu.php">Clear filters</a>
                    </div>
                </div>

                <div class="product-results">
                    <p class="product-results__count" data-total-items="<?= $totalItems ?>">
                        Showing <?= $shownItems ?> out of <?= $totalItems ?> items
                    </p>

                    <section class="product-grid" data-debounce-ms="<?= cartConfig()['quantity_debounce_ms'] ?>">
                        <?php foreach ($products as $product): ?>
                            <?php require $publicRoot . '/components/product-card.php'; ?>
                        <?php endforeach; ?>
                    </section>

                    <?php $emptyStateHidden = $products !== []; ?>
                    <?php require $publicRoot . '/components/empty.php'; ?>
                </div>

                <?php if ($pagination['is_visible']): ?>
                    <div class="pagination">
                        <?php if ($pagination['previous_url'] !== null): ?>
                            <a href="<?= htmlspecialchars($pagination['previous_url'], ENT_QUOTES, 'UTF-8') ?>">Previous</a>
                        <?php else: ?>
                            <span class="pagination__disabled">Previous</span>
                        <?php endif; ?>

                        <?php foreach ($pagination['pages'] as $page): ?>
                            <?php if ($page['is_current']): ?>
                                <span class="pagination__current"><?= $page['number'] ?></span>
                            <?php else: ?>
                                <a href="<?= htmlspecialchars($page['url'], ENT_QUOTES, 'UTF-8') ?>"><?= $page['number'] ?></a>
                            <?php endif; ?>
                        <?php endforeach; ?>

                        <?php if ($pagination['next_url'] !== null): ?>
                            <a href="<?= htmlspecialchars($pagination['next_url'], ENT_QUOTES, 'UTF-8') ?>">Next</a>
                        <?php else: ?>
                            <span class="pagination__disabled">Next</span>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <?php require $publicRoot . '/components/footer.php'; ?>
</body>
</html>
