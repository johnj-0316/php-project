<?php

// public/views/logic/admin/index.php
// Prepares the admin dashboard and renders ../../pages/admin/index.view.php.
// Interacts with products.php, orders.php, and ../logout.php.

$publicRoot = dirname(__DIR__, 3);

require dirname(__DIR__, 2) . '/pages/admin/index.view.php';
