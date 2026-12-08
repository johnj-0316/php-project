<?php

// src/services/registerService.php
// Provides functions for registration validation, password hashing, customer
// account creation, and immediate session creation.
// Interacts with userRepository.php, loginService.php, and sessionRepository.php.

function normalizeEmail(string $email): string
{
    return strtolower(trim($email));
}

// validators

function validateRegistrationInput(string $email, string $password): void
{
    $config = authConfig();
    $emailLength = strlen($email);

    if (
        $emailLength < $config['email_min_length']
        || $emailLength > $config['email_max_length']
    ) {
        throw new InvalidArgumentException(
            "Email must be between {$config['email_min_length']} and "
            . "{$config['email_max_length']} characters."
        );
    }

    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        throw new InvalidArgumentException('Enter a valid email address.');
    }

    if (strlen($password) < $config['password_min_length']) {
        throw new InvalidArgumentException(
            "Password must be at least {$config['password_min_length']} characters."
        );
    }
}

// hash function

function hashUserPassword(string $password): string
{
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    if ($passwordHash === false) {
        throw new RuntimeException('Unable to secure the password.');
    }

    return $passwordHash;
}

// combine registration and session creation in one transaction

function registerUser(PDO $pdo, string $email, string $password): array
{
    $email = normalizeEmail($email);

    validateRegistrationInput($email, $password);

    $pdo->beginTransaction();

    try {
        $userId = createCustomerUser(
            $pdo,
            $email,
            hashUserPassword($password)
        );
        $session = createAuthSession($pdo, $userId);

        $pdo->commit();

        return $session;
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        throw $exception;
    }
}

