<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <?php require $publicRoot . '/components/fontawesome.php'; ?>
    <?php require $publicRoot . '/components/favicon.php'; ?>
    <link rel="stylesheet" href="<?= htmlspecialchars(assetUrl($publicRoot, '/assets/css/app.css'), ENT_QUOTES, 'UTF-8') ?>">
</head>
<body>
    <?php require $publicRoot . '/components/authenticated-header.php'; ?>

    <main class="site-main admin-add-page">
        <a class="cart-to-menu" href="/views/logic/admin/products.php"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i><span>Back to products</span></a>

        <form class="admin-add-form" action="" method="post" enctype="multipart/form-data">
            <h2>New item</h2>

            <?php if ($formError !== null): ?>
                <p class="auth-form__message auth-form__message--error">
                    <?= htmlspecialchars($formError, ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php endif; ?>

            <div class="form-field">
                <label for="add-image">Photo</label>
                <input
                    id="add-image"
                    name="image"
                    type="file"
                    accept="image/jpeg,image/png,image/webp,image/gif"
                    required
                >
            </div>

            <div class="form-field">
                <label for="add-name">Name</label>
                <input
                    id="add-name"
                    name="name"
                    type="text"
                    maxlength="150"
                    value="<?= htmlspecialchars($form['name'], ENT_QUOTES, 'UTF-8') ?>"
                    required
                >
            </div>

            <div class="form-field">
                <label for="add-category">Category</label>
                <select id="add-category" name="category_id" required>
                    <option value="" disabled <?= $form['category_id'] === '' ? 'selected' : '' ?>>Select a category</option>
                    <?php foreach ($categories as $category): ?>
                        <?php $optionId = (string) $category['id']; ?>
                        <option value="<?= htmlspecialchars($optionId, ENT_QUOTES, 'UTF-8') ?>" <?= $optionId === $form['category_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-field">
                <label for="add-description">Description</label>
                <textarea id="add-description" name="description" rows="3"><?= htmlspecialchars($form['description'], ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>

            <div class="admin-add-form__row">
                <div class="form-field">
                    <label for="add-price">Price</label>
                    <input
                        id="add-price"
                        name="price"
                        type="number"
                        min="0"
                        step="0.01"
                        value="<?= htmlspecialchars($form['price'], ENT_QUOTES, 'UTF-8') ?>"
                        required
                    >
                </div>

                <div class="form-field">
                    <label for="add-stock">Stock</label>
                    <input
                        id="add-stock"
                        name="stock_quantity"
                        type="number"
                        min="0"
                        step="1"
                        value="<?= htmlspecialchars($form['stock_quantity'], ENT_QUOTES, 'UTF-8') ?>"
                        required
                    >
                </div>
            </div>

            <button type="submit">Add item</button>
        </form>
    </main>

    <?php require $publicRoot . '/components/footer.php'; ?>
</body>
</html>
