<?php

// public/views/logic/orders.php
// Loads the authenticated customer's nine most recent orders and renders
// ../pages/orders.view.php.
// Interacts with orderRepository.php and authenticated-header.php.

$projectRoot = dirname(__DIR__, 3);
$publicRoot = dirname(__DIR__, 2);

require_once $projectRoot . '/src/bootstrap.php';

$sessionToken = (string) ($_COOKIE[authConfig()['cookie_name']] ?? '');
$currentUser = getAuthenticatedUser($pdo, $sessionToken);

if ($currentUser === null) {
    header('Location: /views/logic/login.php');
    exit;
}

$pageTitle = 'My orders | meluvfud';
$orders = findRecentOrdersByUser($pdo, (int) $currentUser['id']);

require dirname(__DIR__) . '/pages/orders.view.php';
