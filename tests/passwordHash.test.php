<?php

// tests/passwordHash.test.php
// Tests password hashing functions from src/services/registerService.php.

require dirname(__DIR__) . '/src/config/app.php';
require dirname(__DIR__) . '/src/services/registerService.php';

$password = 'password123';
$firstHash = hashUserPassword($password);
$secondHash = hashUserPassword($password);

if ($firstHash === $password) {
    throw new RuntimeException('The raw password was returned instead of a hash.');
}

if (!password_verify($password, $firstHash)) {
    throw new RuntimeException('The correct password did not verify against its hash.');
}

if (password_verify('incorrect-password', $firstHash)) {
    throw new RuntimeException('An incorrect password verified against the hash.');
}

if ($firstHash === $secondHash) {
    throw new RuntimeException('Repeated hashing did not produce unique salted hashes.');
}

echo "Password hashing tests passed.\n";

