<?php

// tests/userRole.test.php
// Verifies email-suffix role assignment and shared storefront customer profiles.

require dirname(__DIR__) . '/src/bootstrap.php';

$pdo->beginTransaction();

try {
    $suffix = bin2hex(random_bytes(5));
    $customerEmail = "customer-{$suffix}@example.com";
    $adminEmail = "admin-{$suffix}@meluvfud";
    $passwordHash = password_hash('password', PASSWORD_DEFAULT);
    $customerId = createUser($pdo, $customerEmail, $passwordHash);
    $adminId = createUser($pdo, $adminEmail, $passwordHash);
    $customer = findUserByEmail($pdo, $customerEmail);
    $admin = findUserByEmail($pdo, $adminEmail);

    if ($customer === null || $customer['role'] !== 'customer') {
        throw new RuntimeException('A standard email did not receive the customer role.');
    }

    if ($admin === null || $admin['role'] !== 'admin') {
        throw new RuntimeException('A meluvfud email did not receive the admin role.');
    }

    $statement = $pdo->prepare(
        'SELECT COUNT(*) FROM customers WHERE user_id IN (:customer_id, :admin_id)'
    );
    $statement->execute([
        'customer_id' => $customerId,
        'admin_id' => $adminId,
    ]);

    if ((int) $statement->fetchColumn() !== 2) {
        throw new RuntimeException('Both roles require storefront customer profiles.');
    }

    echo "User role tests passed.\n";
} finally {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
}
