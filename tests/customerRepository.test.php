<?php

// tests/customerRepository.test.php
// Verifies customer billing-address creation and updates in a rolled-back transaction.

require dirname(__DIR__) . '/src/bootstrap.php';

$pdo->beginTransaction();

try {
    $email = 'address-test-' . bin2hex(random_bytes(5)) . '@example.com';
    $userId = createUser($pdo, $email, password_hash('password', PASSWORD_DEFAULT));

    saveCustomerAddress(
        $pdo,
        $userId,
        '1 Main Street',
        '',
        'Newark',
        'NJ',
        '07102'
    );

    saveCustomerAddress(
        $pdo,
        $userId,
        '2 Main Street',
        'Apartment 3',
        'Newark',
        'NJ',
        '07102'
    );

    $address = findCustomerAddressByUser($pdo, $userId);

    if (
        $address === null
        || $address['address_line_1'] !== '2 Main Street'
        || $address['address_line_2'] !== 'Apartment 3'
    ) {
        throw new RuntimeException('The customer billing address was not saved correctly.');
    }

    echo "Customer repository tests passed.\n";
} finally {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
}
