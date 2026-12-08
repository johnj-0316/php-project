<?php

// public/views/logic/order-confirmation.php
// Prepares order confirmation data and renders ../pages/order-confirmation.view.php.
// Interacts with ../../../src/repositories/orderRepository.php.

$publicRoot = dirname(__DIR__, 2);

require dirname(__DIR__) . '/pages/order-confirmation.view.php';
