<?php

// tests/adminProduct.test.php
// Verifies admin product listing, stock adjustment, and detail updates in a
// transaction that is always rolled back.

require dirname(__DIR__) . '/src/bootstrap.php';

$pdo->beginTransaction();

try {
    $product = $pdo->query(
        "SELECT id, category_id, name, description, price, stock_quantity, image_url
         FROM products
         WHERE deleted_at IS NULL
         ORDER BY id
         LIMIT 1"
    )->fetch();

    if ($product === false) {
        throw new RuntimeException('A product is required for the admin product test.');
    }

    $adjustedStock = adjustProductStock($pdo, (int) $product['id'], 1);

    if ($adjustedStock !== (int) $product['stock_quantity'] + 1) {
        throw new RuntimeException('The admin stock adjustment failed.');
    }

    $updatedProduct = updateProductDetails(
        $pdo,
        (int) $product['id'],
        (int) $product['category_id'],
        $product['name'] . ' Test',
        (string) $product['description'],
        (string) $product['price'],
        $adjustedStock,
        (string) $product['image_url']
    );

    if (
        $updatedProduct['name'] !== $product['name'] . ' Test'
        || (int) $updatedProduct['stock_quantity'] !== $adjustedStock
    ) {
        throw new RuntimeException('The admin product detail update failed.');
    }

    $adminPage = getAdminMenuPage($pdo, 1);

    if ($adminPage['products'] === [] || $adminPage['total_items'] < 1) {
        throw new RuntimeException('The admin product listing is empty.');
    }

    $cartCustomerId = $pdo->query('SELECT id FROM customers ORDER BY id LIMIT 1')
        ->fetchColumn();

    if ($cartCustomerId !== false) {
        $pdo->prepare(
            'INSERT INTO cart_items (customer_id, product_id, quantity)
             VALUES (:customer_id, :product_id, 1)
             ON CONFLICT (customer_id, product_id) DO NOTHING'
        )->execute([
            'customer_id' => $cartCustomerId,
            'product_id' => $product['id'],
        ]);
    }

    softDeleteProduct($pdo, (int) $product['id']);

    $deleted = $pdo->prepare(
        'SELECT deleted_at IS NOT NULL AS is_deleted, is_available,
                (SELECT COUNT(*) FROM cart_items WHERE product_id = products.id) AS cart_rows
         FROM products
         WHERE id = :product_id'
    );
    $deleted->execute(['product_id' => $product['id']]);
    $deleted = $deleted->fetch();

    if (!$deleted['is_deleted'] || $deleted['is_available'] || (int) $deleted['cart_rows'] !== 0) {
        throw new RuntimeException('The product soft delete did not hide it and clear carts.');
    }

    foreach (getAdminMenuPage($pdo, 1, $product['name'] . ' Test')['products'] as $listed) {
        if ((int) $listed['id'] === (int) $product['id']) {
            throw new RuntimeException('A deleted product is still listed for admins.');
        }
    }

    try {
        adjustProductStock($pdo, (int) $product['id'], 1);
        throw new RuntimeException('A deleted product accepted a stock change.');
    } catch (InvalidArgumentException $exception) {
        // expected
    }

    echo "Admin product tests passed.\n";
} finally {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
}
