<?php

// public/views/pages/index.view.php
// Renders the landing page prepared by public/index.php with shared components.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <?php require $publicRoot . '/components/fontawesome.php'; ?>
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>
    <?php require $publicRoot . '/components/header.php'; ?>

    <?php require $publicRoot . '/components/footer.php'; ?>
</body>
</html>
