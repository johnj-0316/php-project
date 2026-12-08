<?php

// public/index.php
// Prepares the landing page and renders views/pages/index.view.php.
// Interacts with components/header.php and components/footer.php.

$publicRoot = __DIR__;

// config only (for assetUrl); the landing page needs no database connection
require_once dirname(__DIR__) . '/src/config/app.php';
$pageTitle = 'meluvfud';

require __DIR__ . '/views/pages/index.view.php';
