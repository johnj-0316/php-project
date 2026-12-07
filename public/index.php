<?php

// public/index.php
// Interacts with components/header.php, components/product-card.php,
// components/footer.php, ../src/services/catalogService.php,
// assets/js/catalog.js, and assets/js/cart.js.

$projectRoot = dirname(__DIR__);

require_once $projectRoot . '/db/config/database.php';
require_once $projectRoot . '/src/repositories/sessionRepository.php';
require_once $projectRoot . '/src/repositories/productRepository.php';
require_once $projectRoot . '/src/services/loginService.php';
require_once $projectRoot . '/src/services/catalogService.php';

$pdo = databaseConnection();
$sessionToken = (string) ($_COOKIE[authSessionCookieName()] ?? '');
$currentUser = getAuthenticatedUser($pdo, $sessionToken);

if ($currentUser === null) {
    header('Location: /auth/login.php');
    exit;
}

$products = getCatalogProducts($pdo);
$pageTitle = 'meluvfud';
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
    <?php require __DIR__ . '/components/header.php'; ?>

    <main class="site-main catalog-page">
        <section class="catalog-welcome">
            <h1>Welcome</h1>
            <p>
                Signed in as
                <strong><?= htmlspecialchars($currentUser['email'], ENT_QUOTES, 'UTF-8') ?></strong>
            </p>
        </section>

        <section class="product-grid">
            <?php foreach ($products as $product): ?>
                <?php require __DIR__ . '/components/product-card.php'; ?>
            <?php endforeach; ?>
        </section>
    </main>

    <?php require __DIR__ . '/components/footer.php'; ?>
</body>
</html>

