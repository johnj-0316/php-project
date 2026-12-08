<?php

// public/views/pages/register.view.php
// Renders values prepared by ../logic/register.php and includes shared public components.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <?php require $publicRoot . '/components/fontawesome.php'; ?>
    <?php require $publicRoot . '/components/favicon.php'; ?>
    <link rel="stylesheet" href="/assets/css/app.css">
    <script src="/assets/js/auth.js" defer></script>
</head>
<body>
    <?php require $publicRoot . '/components/header.php'; ?>

    <main class="site-main auth-page">
        <section class="auth-panel auth-panel--media">
            <img
                src="<?= htmlspecialchars(assetUrl($publicRoot, '/assets/auth.gif'), ENT_QUOTES, 'UTF-8') ?>"
                alt="Let's eat"
            >
        </section>

        <section class="auth-panel auth-panel--form">
            <form class="auth-form" action="" method="post">
                <h2 class="auth-title">Create your account</h2>

                <?php if ($formError !== null): ?>
                    <p class="auth-form__message auth-form__message--error">
                        <?= htmlspecialchars($formError, ENT_QUOTES, 'UTF-8') ?>
                    </p>
                <?php endif; ?>

                <div class="form-fields">
                    <div class="form-field">
                        <label for="signup-email">Email</label>
                        <input
                            id="signup-email"
                            name="email"
                            type="text"
                            inputmode="email"
                            autocomplete="email"
                            placeholder="you@example.com"
                            value="<?= htmlspecialchars($formEmail, ENT_QUOTES, 'UTF-8') ?>"
                            minlength="<?= authConfig()['email_min_length'] ?>"
                            maxlength="<?= authConfig()['email_max_length'] ?>"
                            required
                        >
                    </div>

                    <div class="form-field">
                        <label for="signup-password">Password</label>
                        <input
                            id="signup-password"
                            name="password"
                            type="password"
                            autocomplete="new-password"
                            placeholder="Enter a password"
                            minlength="<?= authConfig()['password_min_length'] ?>"
                            required
                        >
                    </div>
                </div>

                <button class="auth-form__submit" type="submit">Sign up</button>
                <a class="auth-form__account-link" href="/views/logic/login.php">I signed up before!</a>
            </form>
        </section>
    </main>

    <?php require $publicRoot . '/components/footer.php'; ?>
</body>
</html>
