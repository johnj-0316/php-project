<?php

// tests/checkoutService.test.php
// Verifies checkout persistence inside a transaction that is always rolled back.

require dirname(__DIR__) . '/src/bootstrap.php';

$pdo->beginTransaction();

try {
    $email = 'checkout-test-' . bin2hex(random_bytes(5)) . '@example.com';
    $userId = createUser($pdo, $email, password_hash('password', PASSWORD_DEFAULT));
    $product = $pdo->query(
        "SELECT id, stock_quantity
         FROM products
         WHERE is_available = TRUE AND stock_quantity >= 2
         ORDER BY id
         LIMIT 1"
    )->fetch();

    if ($product === false) {
        throw new RuntimeException('A stocked product is required for the checkout test.');
    }

    $adminEmail = 'checkout-admin-' . bin2hex(random_bytes(5)) . '@example.com';
    $adminId = createUser($pdo, $adminEmail, password_hash('password', PASSWORD_DEFAULT));
    $pdo->prepare(
        "UPDATE users SET role_id = (SELECT id FROM user_roles WHERE name = 'admin')
         WHERE id = :id"
    )->execute(['id' => $adminId]);

    addCartItem($pdo, $userId, (int) $product['id']);
    addCartItem($pdo, $userId, (int) $product['id']);
    $order = createCheckoutOrder($pdo, $userId, 0.06625);

    if (filter_var($order['order_id'], FILTER_VALIDATE_INT) === false) {
        throw new RuntimeException('The checkout order ID is invalid.');
    }

    if (
        $order['customer_email'] !== $email
        || $order['to_email'] !== $email
        || !str_contains($order['order_items'], ' x 2 — $')
        || !isset($order['cost']['subtotal'], $order['cost']['tax'], $order['cost']['total'])
    ) {
        throw new RuntimeException('The EmailJS order payload is invalid.');
    }

    $adminNotification = null;

    foreach ($order['admin_notifications'] as $notification) {
        if ($notification['to_email'] === $adminEmail) {
            $adminNotification = $notification;
        }
    }

    if (
        $adminNotification === null
        || $adminNotification['customer_email'] !== $email
        || $adminNotification['order_items'] !== $order['order_items']
    ) {
        throw new RuntimeException('The admin EmailJS payload is invalid.');
    }

    $statement = $pdo->prepare(
        "SELECT
            order_items.quantity,
            order_notifications.recipient_email,
            products.stock_quantity,
            (SELECT COUNT(*) FROM cart_items WHERE customer_id = orders.customer_id) AS cart_count
         FROM orders
         JOIN order_items ON order_items.order_id = orders.id
         JOIN order_notifications ON order_notifications.order_id = orders.id
         JOIN products ON products.id = order_items.product_id
         WHERE orders.id = :order_id"
    );
    $statement->execute(['order_id' => (int) $order['order_id']]);
    $savedOrder = $statement->fetch();

    if (
        $savedOrder === false
        || (int) $savedOrder['quantity'] !== 2
        || $savedOrder['recipient_email'] !== $email
        || (int) $savedOrder['stock_quantity'] !== (int) $product['stock_quantity'] - 2
        || (int) $savedOrder['cart_count'] !== 0
    ) {
        throw new RuntimeException('The checkout transaction did not persist correctly.');
    }

    $recentOrders = findRecentOrdersByUser($pdo, $userId);

    if (
        count($recentOrders) !== 1
        || $recentOrders[0]['id'] !== (int) $order['order_id']
        || $recentOrders[0]['item_count'] !== 2
        || number_format((float) $recentOrders[0]['total_price'], 2) !== $order['cost']['total']
        || count($recentOrders[0]['items']) !== 1
    ) {
        throw new RuntimeException('The customer order history is incorrect.');
    }

    echo "Checkout service tests passed.\n";
} finally {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
}
