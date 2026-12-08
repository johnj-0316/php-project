<?php

$projectRoot = dirname(__DIR__, 3);

require_once $projectRoot . '/src/bootstrap.php';

$sessionToken = (string) ($_COOKIE[authConfig()['cookie_name']] ?? '');

if ($sessionToken !== '') {
    deleteUserSession($pdo, hash('sha256', $sessionToken));
}

clearSessionCookie();

header('Location: /views/logic/login.php');
exit;

