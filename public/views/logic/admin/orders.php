<?php

// public/views/logic/admin/orders.php
// Prepares admin order data and renders ../../pages/admin/orders.view.php.
// Interacts with ../../../../src/repositories/orderRepository.php.

$publicRoot = dirname(__DIR__, 3);

require dirname(__DIR__, 2) . '/pages/admin/orders.view.php';
