<?php

// public/views/logic/cart.php
// Prepares the cart page and renders ../pages/cart.view.php.
// Interacts with ../../components/cart-item.php, ../../assets/js/cart.js, and checkout.php.

$publicRoot = dirname(__DIR__, 2);

require dirname(__DIR__) . '/pages/cart.view.php';
