<?php

// src/repositories/customerRepository.php
// Reads and writes customer billing addresses in PostgreSQL.
// Interacts with customer.php and the customers/customer_addresses tables.

function findCustomerAddressByUser(PDO $pdo, int $userId): ?array
{
    $statement = $pdo->prepare(
        "SELECT
            customer_addresses.address_line_1,
            customer_addresses.address_line_2,
            customer_addresses.city,
            customer_addresses.state,
            customer_addresses.postal_code
         FROM customers
         JOIN customer_addresses
           ON customer_addresses.customer_id = customers.id
         WHERE customers.user_id = :user_id
         ORDER BY customer_addresses.id
         LIMIT 1"
    );
    $statement->execute(['user_id' => $userId]);

    $address = $statement->fetch();

    return $address === false ? null : $address;
}

function saveCustomerAddress(
    PDO $pdo,
    int $userId,
    string $addressLine1,
    string $addressLine2,
    string $city,
    string $state,
    string $postalCode
): void {
    $statement = $pdo->prepare(
        "UPDATE customer_addresses
         SET address_line_1 = :address_line_1,
             address_line_2 = :address_line_2,
             city = :city,
             state = :state,
             postal_code = :postal_code
         WHERE id = (
            SELECT customer_addresses.id
            FROM customer_addresses
            JOIN customers ON customers.id = customer_addresses.customer_id
            WHERE customers.user_id = :user_id
            ORDER BY customer_addresses.id
            LIMIT 1
         )"
    );
    $statement->execute([
        'user_id' => $userId,
        'address_line_1' => $addressLine1,
        'address_line_2' => $addressLine2 === '' ? null : $addressLine2,
        'city' => $city,
        'state' => $state,
        'postal_code' => $postalCode,
    ]);

    if ($statement->rowCount() > 0) {
        return;
    }

    $statement = $pdo->prepare(
        "INSERT INTO customer_addresses (
            customer_id,
            address_line_1,
            address_line_2,
            city,
            state,
            postal_code
         )
         SELECT id, :address_line_1, :address_line_2, :city, :state, :postal_code
         FROM customers
         WHERE user_id = :user_id"
    );
    $statement->execute([
        'user_id' => $userId,
        'address_line_1' => $addressLine1,
        'address_line_2' => $addressLine2 === '' ? null : $addressLine2,
        'city' => $city,
        'state' => $state,
        'postal_code' => $postalCode,
    ]);

    if ($statement->rowCount() !== 1) {
        throw new RuntimeException('The customer profile does not exist.');
    }
}

