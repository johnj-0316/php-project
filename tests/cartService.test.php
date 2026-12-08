<?php

// tests/cartService.test.php
// Verifies cent-based cart line, tax, and total calculations.

require dirname(__DIR__) . '/src/services/cartService.php';

$checkout = buildCartCheckout([
    [
        'product_id' => 1,
        'name' => 'Test item',
        'price' => '10.00',
        'quantity' => 2,
    ],
], 0.0125);

if ($checkout['items'][0]['line_total'] !== '20.00') {
    throw new RuntimeException('The cart line total is incorrect.');
}

if ($checkout['summary'] !== [
    'items' => '20.00',
    'tax' => '0.25',
    'total' => '20.25',
]) {
    throw new RuntimeException('The cart checkout totals are incorrect.');
}

echo "Cart service tests passed.\n";
