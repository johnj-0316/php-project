<?php

function normalizeLoginEmail(string $email): string
{
    return strtolower(trim($email));
}

function isSecureRequest(): bool
{
    $https = $_SERVER['HTTPS'] ?? '';

    return ($https !== '' && $https !== 'off')
        || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
}

function setSessionCookie(string $token, int $expiresTimestamp): void
{
    setcookie(authConfig()['cookie_name'], $token, [
        'expires' => $expiresTimestamp,
        'path' => '/',
        'secure' => isSecureRequest(),   // only sent over https
        'httponly' => true,              // not readable from JavaScript
        'samesite' => 'Lax',             // not sent on cross-site POSTs
    ]);
}

function clearSessionCookie(): void
{
    setSessionCookie('', time() - 3600);
}

function createAuthSession(PDO $pdo, int $userId): array
{
    $config = authConfig();
    $token = bin2hex(random_bytes($config['session_token_bytes']));
    $sessionHash = hash('sha256', $token);
    $expiresTimestamp = time() + $config['session_lifetime_seconds'];
    $expiresAt = date('Y-m-d H:i:sP', $expiresTimestamp);

    createUserSession($pdo, $userId, $sessionHash, $expiresAt);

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

    // one combined check so the error never reveals which part was wrong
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
