<?php

// tests/userRole.test.php
// Verifies new registrations become customers with a storefront customer profile.
// Admins are promoted directly in the database, never through registration.

require dirname(__DIR__) . '/src/bootstrap.php';

$pdo->beginTransaction();

try {
    $suffix = bin2hex(random_bytes(5));
    $customerEmail = "customer-{$suffix}@example.com";
    $passwordHash = password_hash('password', PASSWORD_DEFAULT);
    $customerId = createUser($pdo, $customerEmail, $passwordHash);
    $customer = findUserByEmail($pdo, $customerEmail);

    if ($customer === null || $customer['role'] !== 'customer') {
        throw new RuntimeException('A new registration did not receive the customer role.');
    }

    $statement = $pdo->prepare('SELECT COUNT(*) FROM customers WHERE user_id = :user_id');
    $statement->execute(['user_id' => $customerId]);

    if ((int) $statement->fetchColumn() !== 1) {
        throw new RuntimeException('A new registration requires a storefront customer profile.');
    }

    if (in_array($customerEmail, findAdminEmails($pdo), true)) {
        throw new RuntimeException('A customer was included in the admin notification list.');
    }

    echo "User role tests passed.\n";
} finally {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
}
