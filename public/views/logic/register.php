<?php

$projectRoot = dirname(__DIR__, 3);
$publicRoot = dirname(__DIR__, 2);
// DON'T DELETE

$pageTitle = 'Sign up | meluvfud';
$formEmail = '';
$formError = null;

require_once $projectRoot . '/src/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formEmail = (string) ($_POST['email'] ?? '');
    $password = (string) ($_POST['password'] ?? '');

    try {
        $session = registerUser($pdo, $formEmail, $password);
        setSessionCookie($session['token'], $session['expires_timestamp']);

        header('Location: /views/logic/menu.php');
        exit;
    } catch (InvalidArgumentException $exception) {
        $formError = $exception->getMessage();
    } catch (PDOException $exception) {
        // 23505 = unique violation, i.e. the email is already registered
        $formError = $exception->getCode() === '23505'
            ? 'An account already exists for this email.'
            : 'Unable to create your account right now.';
    } catch (Throwable $exception) {
        $formError = 'Unable to create your account right now.';
    }
}

require dirname(__DIR__) . '/pages/register.view.php';

