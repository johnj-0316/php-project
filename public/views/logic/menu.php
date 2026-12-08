<?php

// public/views/logic/menu.php
// Prepares the menu page and renders pages/menu.view.php.
// Interacts with ../../../src/bootstrap.php and ../pages/menu.view.php.

$projectRoot = dirname(__DIR__, 3);
$publicRoot = dirname(__DIR__, 2);

require_once $projectRoot . '/src/bootstrap.php';

$products = getMenuProducts($pdo);
$pageTitle = 'meluvfud';

require dirname(__DIR__) . '/pages/menu.view.php';
