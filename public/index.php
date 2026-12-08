<?php

$publicRoot = __DIR__;

// config only (for assetUrl); the landing page needs no database connection
require_once dirname(__DIR__) . '/src/config/app.php';
$pageTitle = 'meluvfud';

require __DIR__ . '/views/pages/index.view.php';
