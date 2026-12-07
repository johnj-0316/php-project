<?php

// public/auth/login.php
// Interacts with ../../src/services/authService.php,
// ../../src/views/auth/login.view.php, and ../admin/index.php.

$projectRoot = dirname(__DIR__, 2);
$publicRoot = dirname(__DIR__);
$pageTitle = 'Log in | meluvfud';
$registrationComplete = ($_GET['registered'] ?? '') === '1';

require $projectRoot . '/src/views/auth/login.view.php';

