<?php

// src/repositories/sessionRepository.php
// This functional module will create, find, expire, and delete hashed user-session
// records in PostgreSQL.
// Interacts with db/config/database.php and loginService.php.

function createUserSession(
    PDO $pdo,
    int $userId,
    string $sessionHash,
    string $expiresAt
): void {
    $pdo->exec(
        'DELETE FROM user_sessions WHERE expires_at <= CURRENT_TIMESTAMP'
    );

    $statement = $pdo->prepare(
        "INSERT INTO user_sessions (session_id_hash, user_id, expires_at)
         VALUES (:session_id_hash, :user_id, :expires_at)"
    );
    $statement->execute([
        'session_id_hash' => $sessionHash,
        'user_id' => $userId,
        'expires_at' => $expiresAt,
    ]);
}

function findUserBySessionHash(PDO $pdo, string $sessionHash): ?array
{
    $statement = $pdo->prepare(
        "SELECT users.id, users.email, user_roles.name AS role
         FROM user_sessions
         JOIN users ON users.id = user_sessions.user_id
         JOIN user_roles ON user_roles.id = users.role_id
         WHERE user_sessions.session_id_hash = :session_id_hash
           AND user_sessions.expires_at > CURRENT_TIMESTAMP
         LIMIT 1"
    );
    $statement->execute(['session_id_hash' => $sessionHash]);

    $user = $statement->fetch();

    return $user === false ? null : $user;
}

function deleteUserSession(PDO $pdo, string $sessionHash): void
{
    $statement = $pdo->prepare(
        'DELETE FROM user_sessions WHERE session_id_hash = :session_id_hash'
    );
    $statement->execute(['session_id_hash' => $sessionHash]);
}

