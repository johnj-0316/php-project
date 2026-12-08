<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <?php require $publicRoot . '/components/fontawesome.php'; ?>
    <?php require $publicRoot . '/components/favicon.php'; ?>
    <link rel="stylesheet" href="<?= htmlspecialchars(assetUrl($publicRoot, '/assets/css/app.css'), ENT_QUOTES, 'UTF-8') ?>">
    <script src="<?= htmlspecialchars(assetUrl($publicRoot, '/assets/js/catalog.js'), ENT_QUOTES, 'UTF-8') ?>" defer></script>
    <script src="<?= htmlspecialchars(assetUrl($publicRoot, '/assets/js/admin-products.js'), ENT_QUOTES, 'UTF-8') ?>" defer></script>
</head>
<body>
    <?php require $publicRoot . '/components/authenticated-header.php'; ?>

    <main class="site-main catalog-page">
        <section class="admin-products">
            <div class="admin-products__toolbar">
                <h2>Products</h2>
                <div class="admin-products__actions">
                    <a class="admin-products__new" href="/views/logic/admin/add.php">+ New Item</a>
                    <form class="menu-search" action="" method="get">
                        <input
                            name="search"
                            type="search"
                            placeholder="Search products"
                            value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>"
                            maxlength="<?= menuConfig()['search_max_length'] ?>"
                            data-debounce-ms="<?= menuConfig()['search_debounce_ms'] ?>"
                        >
                    </form>
                </div>
            </div>

            <p
                class="admin-products__count"
                data-shown-items="<?= $shownItems ?>"
                data-total-items="<?= $totalItems ?>"
            >
                Showing <?= $shownItems ?> out of <?= $totalItems ?> products
            </p>

            <div class="admin-products__list">
                <?php foreach ($products as $product): ?>
                    <?php require $publicRoot . '/components/admin-product-row.php'; ?>
                <?php endforeach; ?>

                <?php $emptyStateHidden = $products !== []; ?>
                <?php require $publicRoot . '/components/empty.php'; ?>
            </div>

            <?php require $publicRoot . '/components/pagination.php'; ?>
        </section>
    </main>

    <?php require $publicRoot . '/components/footer.php'; ?>
</body>
</html>
