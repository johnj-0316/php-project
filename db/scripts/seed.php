<?php

declare(strict_types=1);

require dirname(__DIR__) . '/config/database.php';

$pdo = databaseConnection();
$seedFiles = glob(dirname(__DIR__) . '/seeds/*.sql');

if ($seedFiles === false) {
    throw new RuntimeException('Unable to read the seeds directory.');
}

sort($seedFiles, SORT_STRING);

foreach ($seedFiles as $file) {
    $sql = file_get_contents($file);

    if ($sql === false) {
        throw new RuntimeException('Unable to read seed: ' . basename($file));
    }

    $pdo->exec($sql);
    echo 'Applied ' . basename($file) . "\n";
}

