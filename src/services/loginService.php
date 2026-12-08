<?php

// src/services/loginService.php
// Provides functions for credential verification, session creation, and current
// user lookup.
// Interacts with userRepository.php and sessionRepository.php.

function normalizeLoginEmail(string $email): string
{
    return strtolower(trim($email));
}

function createAuthSession(PDO $pdo, int $userId): array
{
    // use global config for values
    $config = authConfig();
    $token = bin2hex(random_bytes($config['session_token_bytes']));
    $sessionHash = hash('sha256', $token);
    $expiresTimestamp = time() + $config['session_lifetime_seconds'];
    $expiresAt = date('Y-m-d H:i:sP', $expiresTimestamp);

    createUserSession(
        $pdo,
        $userId,
        $sessionHash,
        $expiresAt
    );

    return [
        'token' => $token,
        'expires_timestamp' => $expiresTimestamp,
    ];
}

function loginUser(PDO $pdo, string $email, string $password): array
{
    $config = authConfig();
    $email = normalizeLoginEmail($email);
    $emailLength = strlen($email);


    // validators 
    // keep checks together to prevent error specificity.
    if (
        $emailLength < $config['email_min_length']
        || $emailLength > $config['email_max_length']
        || filter_var($email, FILTER_VALIDATE_EMAIL) === false
        || strlen($password) < $config['password_min_length']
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

    return createAuthSession($pdo, (int) $user['id']);
}

function getAuthenticatedUser(PDO $pdo, string $token): ?array
{
    if ($token === '') {
        return null;
    }

    return findUserBySessionHash($pdo, hash('sha256', $token));
}
