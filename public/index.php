<?php

// public/index.php
// Prepares the landing page and renders views/pages/index.view.php.
// Interacts with components/header.php and components/footer.php.

$publicRoot = __DIR__;
$pageTitle = 'meluvfud';

require __DIR__ . '/views/pages/index.view.php';
