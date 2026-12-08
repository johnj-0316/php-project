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

    <main class="site-main customer-page">
        <a class="cart-to-menu" href="/views/logic/menu.php"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i><span>Back to menu</span></a>

        <form class="customer-form" action="" method="post">
            <fieldset>
                <legend>Billing address</legend>

                <?php if ($formError !== null): ?>
                    <p class="auth-form__message auth-form__message--error">
                        <?= htmlspecialchars($formError, ENT_QUOTES, 'UTF-8') ?>
                    </p>
                <?php endif; ?>

                <?php if ($formSuccess !== null): ?>
                    <p class="auth-form__message auth-form__message--success">
                        <?= htmlspecialchars($formSuccess, ENT_QUOTES, 'UTF-8') ?>
                    </p>
                <?php endif; ?>

                <div class="form-field">
                    <label for="address-line-1">Address</label>
                    <input
                        id="address-line-1"
                        name="address_line_1"
                        type="text"
                        maxlength="255"
                        value="<?= htmlspecialchars($formValues['address_line_1'], ENT_QUOTES, 'UTF-8') ?>"
                        required
                    >
                </div>

                <div class="form-field">
                    <label for="address-line-2">Address line 2</label>
                    <input
                        id="address-line-2"
                        name="address_line_2"
                        type="text"
                        maxlength="255"
                        value="<?= htmlspecialchars($formValues['address_line_2'], ENT_QUOTES, 'UTF-8') ?>"
                    >
                </div>

                <div class="form-field">
                    <label for="city">City</label>
                    <input
                        id="city"
                        name="city"
                        type="text"
                        maxlength="100"
                        value="<?= htmlspecialchars($formValues['city'], ENT_QUOTES, 'UTF-8') ?>"
                        required
                    >
                </div>

                <div class="form-field">
                    <label for="state">State</label>
                    <input
                        id="state"
                        name="state"
                        type="text"
                        maxlength="100"
                        value="<?= htmlspecialchars($formValues['state'], ENT_QUOTES, 'UTF-8') ?>"
                        required
                    >
                </div>

                <div class="form-field">
                    <label for="postal-code">Postal code</label>
                    <input
                        id="postal-code"
                        name="postal_code"
                        type="text"
                        maxlength="20"
                        value="<?= htmlspecialchars($formValues['postal_code'], ENT_QUOTES, 'UTF-8') ?>"
                        required
                    >
                </div>

                <button type="submit">Save details</button>
            </fieldset>
        </form>
    </main>

    <?php require $publicRoot . '/components/footer.php'; ?>
</body>
</html>
