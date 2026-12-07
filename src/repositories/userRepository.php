<?php

// src/repositories/userRepository.php
// Provides functions that persist user credentials and role assignments in
// PostgreSQL.
// Interacts with db/config/database.php and authService.php.

function createCustomerUser(
    PDO $pdo,
    string $email,
    string $passwordHash
): int {
    $statement = $pdo->prepare(
        "INSERT INTO users (role_id, email, password_hash)
         SELECT id, :email, :password_hash
         FROM user_roles
         WHERE name = 'customer'
         RETURNING id"
    );

    $statement->execute([
        'email' => $email,
        'password_hash' => $passwordHash,
    ]);

    $userId = $statement->fetchColumn();

    if ($userId === false) {
        throw new RuntimeException('The customer role has not been configured.');
    }

    return (int) $userId;
}

