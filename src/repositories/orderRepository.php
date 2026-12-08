<?php

// src/repositories/orderRepository.php
// Persists orders, order items, stock changes, notification records, and cart
// cleanup in PostgreSQL.
// Interacts with db/config/database.php and checkoutService.php.

function findCheckoutCartForUpdate(PDO $pdo, int $userId): array
{
    $statement = $pdo->prepare(
        "SELECT
            customers.id AS customer_id,
            users.email,
            products.id AS product_id,
            products.name,
            products.price,
            products.stock_quantity,
            cart_items.quantity
         FROM customers
         JOIN users ON users.id = customers.user_id
         JOIN cart_items ON cart_items.customer_id = customers.id
         JOIN products ON products.id = cart_items.product_id
         WHERE customers.user_id = :user_id
           AND products.is_available = TRUE
         ORDER BY products.id
         FOR UPDATE OF cart_items, products"
    );
    $statement->execute(['user_id' => $userId]);

    return $statement->fetchAll();
}

function insertOrder(
    PDO $pdo,
    int $customerId,
    float $taxRate
): int {
    $statement = $pdo->prepare(
        "WITH next_order AS (
            SELECT nextval(pg_get_serial_sequence('orders', 'id')) AS id
         )
         INSERT INTO orders (
            id,
            order_number,
            customer_id,
            fulfillment_method_id,
            status_id,
            tax_rate
         )
         SELECT next_order.id, next_order.id::text, :customer_id,
                fulfillment_methods.id,
                order_statuses.id, :tax_rate
         FROM next_order
         CROSS JOIN fulfillment_methods
         CROSS JOIN order_statuses
         WHERE fulfillment_methods.name = 'pickup'
           AND order_statuses.name = 'pending'
         RETURNING orders.id"
    );
    $statement->execute([
        'customer_id' => $customerId,
        'tax_rate' => $taxRate,
    ]);

    $orderId = $statement->fetchColumn();

    if ($orderId === false) {
        throw new RuntimeException('Order lookup values have not been configured.');
    }

    return (int) $orderId;
}

function insertOrderItem(
    PDO $pdo,
    int $orderId,
    int $productId,
    string $unitPrice,
    int $quantity
): void {
    $statement = $pdo->prepare(
        "INSERT INTO order_items (order_id, product_id, unit_price, quantity)
         VALUES (:order_id, :product_id, :unit_price, :quantity)"
    );
    $statement->execute([
        'order_id' => $orderId,
        'product_id' => $productId,
        'unit_price' => $unitPrice,
        'quantity' => $quantity,
    ]);
}

function reduceProductStock(PDO $pdo, int $productId, int $quantity): void
{
    $statement = $pdo->prepare(
        "UPDATE products
         SET stock_quantity = stock_quantity - :quantity,
             is_available = (stock_quantity - :availability_quantity) > 0
         WHERE id = :product_id
           AND stock_quantity >= :quantity"
    );
    $statement->execute([
        'product_id' => $productId,
        'quantity' => $quantity,
        'availability_quantity' => $quantity,
    ]);

    if ($statement->rowCount() !== 1) {
        throw new InvalidArgumentException('An item no longer has enough stock.');
    }
}

function clearCustomerCart(PDO $pdo, int $customerId): void
{
    $statement = $pdo->prepare(
        'DELETE FROM cart_items WHERE customer_id = :customer_id'
    );
    $statement->execute(['customer_id' => $customerId]);
}

function createOrderNotification(
    PDO $pdo,
    int $orderId,
    string $recipientEmail
): void {
    $statement = $pdo->prepare(
        "INSERT INTO order_notifications (
            order_id,
            notification_type,
            recipient_email
         ) VALUES (:order_id, 'order_confirmation', :recipient_email)"
    );
    $statement->execute([
        'order_id' => $orderId,
        'recipient_email' => $recipientEmail,
    ]);
}

