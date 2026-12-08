<?php

// public/views/logic/register.php
// Interacts with ../../../src/services/registerService.php and
// ../pages/register.view.php.

$projectRoot = dirname(__DIR__, 3);
$publicRoot = dirname(__DIR__, 2);
// DON'T DELETE

$pageTitle = 'Sign up | meluvfud';
$formEmail = '';
$formError = null;

require_once $projectRoot . '/src/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // read email and password from form
    $formEmail = (string) ($_POST['email'] ?? '');
    $password = (string) ($_POST['password'] ?? '');

    // register the user and create their authenticated session
    try {
        $session = registerUser(
            $pdo,
            $formEmail,
            $password
        );

        $isSecure = (
            ($_SERVER['HTTPS'] ?? '') !== ''
            && ($_SERVER['HTTPS'] ?? '') !== 'off'
        ) || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';

        setcookie(authConfig()['cookie_name'], $session['token'], [
            'expires' => $session['expires_timestamp'],
            'path' => '/',
            'secure' => $isSecure,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);

        header('Location: /views/logic/menu.php');
        exit;

    // error catching
    } catch (InvalidArgumentException $exception) {
        // invalid value
        $formError = $exception->getMessage();
    } catch (PDOException $exception) {
        // email collision
        // code 7: fail to write to db
        $formError = $exception->getCode() === '23505'
            ? 'An account already exists for this email.'
            : 'Unable to create your account right now. Error code: ' . $exception->getCode();
    } catch (Throwable $exception) {
        // umbrella
        $formError = 'Unable to create your account right now.';
    }
}

require dirname(__DIR__) . '/pages/register.view.php';

