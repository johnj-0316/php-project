<?php

// public/auth/register.php
// Interacts with ../assets/js/auth.js and ../../src/services/AuthService.php.

$pageTitle = 'Sign up | meluvfud';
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
    <?php require dirname(__DIR__) . '/components/header.php'; ?>

    <main class="site-main auth-page">
        <section>
        </section>

        <section class="auth-panel auth-panel--form">
            <form class="auth-form" action="#" method="post">
                <h2 class="auth-title">Create your account</h2>

                <div class="form-fields">
                    <div class="form-field">
                        <label for="signup-email">Email</label>
                        <input
                            id="signup-email"
                            name="email"
                            type="email"
                            autocomplete="email"
                            placeholder="you@example.com"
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
                            required
                        >
                    </div>
                </div>

                <button class="auth-form__submit" type="submit">Sign up</button>
                <a class="auth-form__account-link" href="#">Don't have an account?</a>
            </form>
        </section>
    </main>

    <?php require dirname(__DIR__) . '/components/footer.php'; ?>
</body>
</html>

