<?php

$projectRoot = dirname(__DIR__, 3);
$publicRoot = dirname(__DIR__, 2);

require_once $projectRoot . '/src/bootstrap.php';

$sessionToken = (string) ($_COOKIE[authConfig()['cookie_name']] ?? '');
$currentUser = getAuthenticatedUser($pdo, $sessionToken);

if ($currentUser !== null) {
    header('Location: /views/logic/menu.php');
    exit;
}

$pageTitle = 'Log in | meluvfud';
$formEmail = '';
$formError = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formEmail = (string) ($_POST['email'] ?? '');
    $password = (string) ($_POST['password'] ?? '');

    try {
        $session = loginUser($pdo, $formEmail, $password);
        setSessionCookie($session['token'], $session['expires_timestamp']);

        header('Location: /views/logic/menu.php');
        exit;
    } catch (InvalidArgumentException $exception) {
        $formError = $exception->getMessage();
    } catch (Throwable $exception) {
        $formError = 'Unable to sign in right now.';
    }
}

require dirname(__DIR__) . '/pages/login.view.php';

