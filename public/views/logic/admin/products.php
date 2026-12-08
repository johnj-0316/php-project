<?php

// public/views/logic/admin/products.php
// Prepares admin product data and renders ../../pages/admin/products.view.php.
// Interacts with ../../../../src/repositories/productRepository.php.

$publicRoot = dirname(__DIR__, 3);

require dirname(__DIR__, 2) . '/pages/admin/products.view.php';
