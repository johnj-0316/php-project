<?php

// public/index.php
// Interacts with components/header.php, components/product-card.php,
// components/footer.php, ../src/services/catalogService.php,
// assets/js/catalog.js, and assets/js/cart.js.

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

    <main class="site-main">
    </main>

    <?php require __DIR__ . '/components/footer.php'; ?>
</body>
</html>

