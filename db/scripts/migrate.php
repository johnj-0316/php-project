<?php

declare(strict_types=1);

require dirname(__DIR__) . '/config/database.php';

$pdo = databaseConnection();

$pdo->exec(
    'CREATE TABLE IF NOT EXISTS schema_migrations (
        migration VARCHAR(255) PRIMARY KEY,
        applied_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP
    )'
);

$migrationFiles = glob(dirname(__DIR__) . '/migrations/*.sql');

if ($migrationFiles === false) {
    throw new RuntimeException('Unable to read the migrations directory.');
}

sort($migrationFiles, SORT_STRING);

$alreadyApplied = $pdo
    ->query('SELECT migration FROM schema_migrations')
    ->fetchAll(PDO::FETCH_COLUMN);

foreach ($migrationFiles as $file) {
    $migration = basename($file);

    if (in_array($migration, $alreadyApplied, true)) {
        echo "Skipped {$migration}\n";
        continue;
    }

    $sql = file_get_contents($file);

    if ($sql === false) {
        throw new RuntimeException("Unable to read migration: {$migration}");
    }

    $pdo->beginTransaction();

    try {
        $pdo->exec($sql);
        $statement = $pdo->prepare(
            'INSERT INTO schema_migrations (migration) VALUES (:migration)'
        );
        $statement->execute(['migration' => $migration]);
        $pdo->commit();
        echo "Applied {$migration}\n";
    } catch (Throwable $exception) {
        $pdo->rollBack();
        throw $exception;
    }
}

