<?php

// src/services/authService.php
// Provides authentication functions for registration and, later, login, logout,
// and session validation.
// Interacts with userRepository.php, sessionRepository.php, and
// customerRepository.php.

function normalizeEmail(string $email): string
{
    return strtolower(trim($email));
}

// validators

function validateRegistrationInput(string $email, string $password): void
{
    $emailLength = strlen($email);

    if ($emailLength < 15 || $emailLength > 50) {
        throw new InvalidArgumentException(
            'Email must be between 15 and 50 characters.'
        );
    }

    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        throw new InvalidArgumentException('Enter a valid email address.');
    }

    if (strlen($password) < 8) {
        throw new InvalidArgumentException(
            'Password must be at least 8 characters.'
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

function registerUser(PDO $pdo, string $email, string $password): int
{
    $email = normalizeEmail($email);

    validateRegistrationInput($email, $password);

    return createCustomerUser(
        $pdo,
        $email,
        hashUserPassword($password)
    );
}

