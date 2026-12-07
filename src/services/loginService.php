<?php

// src/services/loginService.php
// Provides functions for credential verification, session creation, and current
// user lookup.
// Interacts with userRepository.php and sessionRepository.php.

function normalizeLoginEmail(string $email): string
{
    return strtolower(trim($email));
}

function authSessionCookieName(): string
{
    return 'meluvfud_session';
}

function loginUser(PDO $pdo, string $email, string $password): array
{
    $email = normalizeLoginEmail($email);
    $emailLength = strlen($email);


    // validators 
    if (
        $emailLength < 15
        || $emailLength > 50
        || filter_var($email, FILTER_VALIDATE_EMAIL) === false
        || strlen($password) < 8
    ) {
        throw new InvalidArgumentException('Invalid email or password.');
    }

    $user = findUserByEmail($pdo, $email);

    if (
        $user === null
        || !password_verify($password, $user['password_hash'])
    ) {
        throw new InvalidArgumentException('Invalid email or password.');
    }

    // session id hashing
    $token = bin2hex(random_bytes(32));
    $sessionHash = hash('sha256', $token);
    $expiresTimestamp = time() + 3600;
    $expiresAt = date('Y-m-d H:i:sP', $expiresTimestamp);

    createUserSession(
        $pdo,
        (int) $user['id'],
        $sessionHash,
        $expiresAt
    );

    return [
        'token' => $token,
        'expires_timestamp' => $expiresTimestamp,
    ];
}

function getAuthenticatedUser(PDO $pdo, string $token): ?array
{
    if ($token === '') {
        return null;
    }

    return findUserBySessionHash($pdo, hash('sha256', $token));
}
