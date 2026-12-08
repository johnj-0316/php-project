<?php

// src/bootstrap.php
// Loads shared database, repository, and service functions and creates one PDO
// connection for the current request.

require_once dirname(__DIR__) . '/db/config/database.php';
loadEnvironmentFile(dirname(__DIR__) . '/.env');
require_once __DIR__ . '/config/app.php';

require_once __DIR__ . '/repositories/cartRepository.php';
require_once __DIR__ . '/repositories/customerRepository.php';
require_once __DIR__ . '/repositories/orderRepository.php';
require_once __DIR__ . '/repositories/productRepository.php';
require_once __DIR__ . '/repositories/sessionRepository.php';
require_once __DIR__ . '/repositories/userRepository.php';

require_once __DIR__ . '/services/cartService.php';
require_once __DIR__ . '/services/checkoutService.php';
require_once __DIR__ . '/services/loginService.php';
require_once __DIR__ . '/services/menuService.php';
require_once __DIR__ . '/services/registerService.php';

$pdo = databaseConnection();
