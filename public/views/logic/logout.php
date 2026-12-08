<?php

// public/views/logic/logout.php
// Deletes the active database session, expires its cookie, and returns the user
// to login.php.
// Interacts with sessionRepository.php and login.php.

$projectRoot = dirname(__DIR__, 3);

require_once $projectRoot . '/src/bootstrap.php';

$config = authConfig();
$sessionToken = (string) ($_COOKIE[$config['cookie_name']] ?? '');

if ($sessionToken !== '') {
    deleteUserSession($pdo, hash('sha256', $sessionToken));
}

$isSecure = (
    ($_SERVER['HTTPS'] ?? '') !== ''
    && ($_SERVER['HTTPS'] ?? '') !== 'off'
) || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';

setcookie($config['cookie_name'], '', [
    'expires' => time() - 3600,
    'path' => '/',
    'secure' => $isSecure,
    'httponly' => true,
    'samesite' => 'Lax',
]);

header('Location: /views/logic/login.php');
exit;

