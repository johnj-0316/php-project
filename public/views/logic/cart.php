<?php

// public/views/logic/cart.php
// Prepares the cart page and renders ../pages/cart.view.php.
// Interacts with ../../components/cart-item.php, ../../assets/js/cart.js, and checkout.php.

$projectRoot = dirname(__DIR__, 3);
$publicRoot = dirname(__DIR__, 2);

require_once $projectRoot . '/src/bootstrap.php';

$sessionToken = (string) ($_COOKIE[authConfig()['cookie_name']] ?? '');
$currentUser = getAuthenticatedUser($pdo, $sessionToken);

if ($currentUser === null) {
    header('Location: /views/logic/login.php');
    exit;
}

$pageTitle = 'Your cart | meluvfud';
$cartItems = getUserCartItems($pdo, (int) $currentUser['id']);

require dirname(__DIR__) . '/pages/cart.view.php';
