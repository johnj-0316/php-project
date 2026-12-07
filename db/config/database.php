<?php

declare(strict_types=1);

/**
 * Load simple KEY=VALUE entries for local use without an external package.
 * Render supplies the same values through its Environment settings.
 */
function loadDatabaseEnvironment(string $path): void {
    if (!is_file($path)) {
        return;
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    if ($lines === false) {
        throw new RuntimeException("Unable to read environment file: {$path}");
    }

    foreach ($lines as $line) {
        $line = trim($line);

        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }

        [$key, $value] = array_map('trim', explode('=', $line, 2));
        $value = trim($value, "\"'");

        if ($key !== '' && getenv($key) === false) {
            putenv("{$key}={$value}");
            $_ENV[$key] = $value;
        }
    }
}

function databaseConnection(): PDO {
    loadDatabaseEnvironment(dirname(__DIR__) . '/credentials/.env');

    $databaseUrl = getenv('DATABASE_URL');

    if ($databaseUrl !== false && $databaseUrl !== '') {
        $parts = parse_url($databaseUrl);

        if ($parts === false || !isset($parts['host'], $parts['path'])) {
            throw new RuntimeException('DATABASE_URL is not a valid PostgreSQL URL.');
        }

        parse_str($parts['query'] ?? '', $query);

        $host = $parts['host'];
        $port = (string) ($parts['port'] ?? 5432);
        $name = ltrim($parts['path'], '/');
        $user = urldecode($parts['user'] ?? '');
        $password = urldecode($parts['pass'] ?? '');
        $sslMode = (string) ($query['sslmode'] ?? 'prefer');
    } else {
        $host = getenv('DB_HOST') ?: 'localhost';
        $port = getenv('DB_PORT') ?: '5432';
        $name = getenv('DB_NAME') ?: 'food_store';
        $user = getenv('DB_USER') ?: 'postgres';
        $password = getenv('DB_PASSWORD') ?: '';
        $sslMode = getenv('DB_SSLMODE') ?: 'prefer';
    }

    if ($name === '' || $user === '') {
        throw new RuntimeException('Database name and user are required.');
    }

    $dsn = sprintf(
        'pgsql:host=%s;port=%s;dbname=%s;sslmode=%s',
        $host,
        $port,
        $name,
        $sslMode
    );

    return new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}

