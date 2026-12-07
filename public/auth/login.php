<?php

// public/auth/login.php
// Interacts with ../../src/services/loginService.php,
// ../../src/views/auth/login.view.php, and ../admin/index.php.

$projectRoot = dirname(__DIR__, 2);
$publicRoot = dirname(__DIR__);

require_once $projectRoot . '/db/config/database.php';
require_once $projectRoot . '/src/repositories/userRepository.php';
require_once $projectRoot . '/src/repositories/sessionRepository.php';
require_once $projectRoot . '/src/services/loginService.php';

$pageTitle = 'Log in | meluvfud';
$registrationComplete = ($_GET['registered'] ?? '') === '1';
$formEmail = '';
$formError = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formEmail = (string) ($_POST['email'] ?? '');
    $password = (string) ($_POST['password'] ?? '');

    try {
        $session = loginUser(
            databaseConnection(),
            $formEmail,
            $password
        );
        $isSecure = (
            ($_SERVER['HTTPS'] ?? '') !== ''
            && ($_SERVER['HTTPS'] ?? '') !== 'off'
        ) || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';

        setcookie(authSessionCookieName(), $session['token'], [
            'expires' => $session['expires_timestamp'],
            'path' => '/',
            'secure' => $isSecure,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);

        header('Location: /index.php');
        exit;
    } catch (InvalidArgumentException $exception) {
        $formError = $exception->getMessage();
    } catch (Throwable $exception) {
        $formError = 'Unable to sign in right now.';
    }
}

require $projectRoot . '/src/views/auth/login.view.php';

