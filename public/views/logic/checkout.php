<?php

// public/views/logic/checkout.php
// Prepares checkout data and renders ../pages/checkout.view.php.
// Interacts with ../../../src/services/checkoutService.php and ../../api/order-notification.php.

$publicRoot = dirname(__DIR__, 2);

require dirname(__DIR__) . '/pages/checkout.view.php';
