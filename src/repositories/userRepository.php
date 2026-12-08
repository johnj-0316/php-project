<?php

// src/repositories/userRepository.php
// Provides functions that persist user credentials and role assignments in
// PostgreSQL.
// Interacts with db/config/database.php, registerService.php, and loginService.php.

function createUser(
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

function findUserByEmail(PDO $pdo, string $email): ?array
{
    $statement = $pdo->prepare(
        "SELECT users.id, users.email, users.password_hash, user_roles.name AS role
         FROM users
         JOIN user_roles ON user_roles.id = users.role_id
         WHERE users.email = :email
         LIMIT 1"
    );
    $statement->execute(['email' => $email]);

    $user = $statement->fetch();

    return $user === false ? null : $user;
}

// order notifications go to every admin account

function findAdminEmails(PDO $pdo): array
{
    return $pdo->query(
        "SELECT users.email
         FROM users
         JOIN user_roles ON user_roles.id = users.role_id
         WHERE user_roles.name = 'admin'
         ORDER BY users.id"
    )->fetchAll(PDO::FETCH_COLUMN);
}
