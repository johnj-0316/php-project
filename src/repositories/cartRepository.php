<?php

// src/repositories/cartRepository.php
// Persists customer cart quantities and reads cart products from PostgreSQL.
// Interacts with cartService.php, customers, products, and cart_items.

function addCartItem(PDO $pdo, int $userId, int $productId): int
{
    $statement = $pdo->prepare(
        "INSERT INTO cart_items (customer_id, product_id, quantity)
         SELECT customers.id, products.id, 1
         FROM customers
         JOIN products ON products.id = :product_id
         WHERE customers.user_id = :user_id
           AND products.is_available = TRUE
           AND products.stock_quantity > 0
         ON CONFLICT (customer_id, product_id)
         DO UPDATE SET quantity = LEAST(
             cart_items.quantity + 1,
             (SELECT stock_quantity FROM products WHERE id = EXCLUDED.product_id)
         )
         RETURNING quantity"
    );
    $statement->execute([
        'user_id' => $userId,
        'product_id' => $productId,
    ]);

    $quantity = $statement->fetchColumn();

    if ($quantity === false) {
        throw new InvalidArgumentException('The product cannot be added to the cart.');
    }

    return (int) $quantity;
}

function findCartItemsByUser(PDO $pdo, int $userId): array
{
    $statement = $pdo->prepare(
        "SELECT
            products.id AS product_id,
            products.name,
            products.price,
            products.image_url,
            categories.name AS category_name,
            cart_items.quantity
         FROM cart_items
         JOIN customers ON customers.id = cart_items.customer_id
         JOIN products ON products.id = cart_items.product_id
         LEFT JOIN categories ON categories.id = products.category_id
         WHERE customers.user_id = :user_id
         ORDER BY cart_items.created_at, products.name"
    );
    $statement->execute(['user_id' => $userId]);

    return $statement->fetchAll();
}

function findCartProductIdsByUser(PDO $pdo, int $userId): array
{
    $statement = $pdo->prepare(
        "SELECT cart_items.product_id
         FROM cart_items
         JOIN customers ON customers.id = cart_items.customer_id
         WHERE customers.user_id = :user_id"
    );
    $statement->execute(['user_id' => $userId]);

    return array_map('intval', $statement->fetchAll(PDO::FETCH_COLUMN));
}
