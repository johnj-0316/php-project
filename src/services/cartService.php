<?php

// src/services/cartService.php
// Coordinates authenticated cart writes and cart-page reads.
// Interacts with cartRepository.php.

function addProductToCart(PDO $pdo, int $userId, int $productId): int
{
    if ($productId < 1) {
        throw new InvalidArgumentException('Select a valid product.');
    }

    return addCartItem($pdo, $userId, $productId);
}

function getUserCartItems(PDO $pdo, int $userId): array
{
    return findCartItemsByUser($pdo, $userId);
}

function getUserCartProductIds(PDO $pdo, int $userId): array
{
    return findCartProductIdsByUser($pdo, $userId);
}

function getUserCartQuantities(PDO $pdo, int $userId): array
{
    return findCartQuantitiesByUser($pdo, $userId);
}

function changeCartItemQuantity(
    PDO $pdo,
    int $userId,
    int $productId,
    int $change
): array {
    if ($productId < 1 || !in_array($change, [-1, 1], true)) {
        throw new InvalidArgumentException('Invalid cart update.');
    }

    $ownsTransaction = !$pdo->inTransaction();

    if ($ownsTransaction) {
        $pdo->beginTransaction();
    }

    try {
        $item = findCartItemForUpdate($pdo, $userId, $productId);

        if ($item === null) {
            throw new InvalidArgumentException('The cart item does not exist.');
        }

        $quantity = (int) $item['quantity'];
        $stockQuantity = (int) $item['stock_quantity'];
        $newQuantity = $change > 0
            ? min($quantity + 1, $stockQuantity)
            : $quantity - 1;
        $removed = $newQuantity <= 0;

        if ($removed) {
            deleteCartItem($pdo, $userId, $productId);
            $newQuantity = 0;
        } else {
            updateCartItemQuantity($pdo, $userId, $productId, $newQuantity);
        }

        if ($ownsTransaction) {
            $pdo->commit();
        }

        return ['quantity' => $newQuantity, 'removed' => $removed];
    } catch (Throwable $exception) {
        if ($ownsTransaction && $pdo->inTransaction()) {
            $pdo->rollBack();
        }

        throw $exception;
    }
}

function setCartItemQuantity(
    PDO $pdo,
    int $userId,
    int $productId,
    int $requestedQuantity
): array {
    if ($productId < 1 || $requestedQuantity < 0) {
        throw new InvalidArgumentException('Invalid cart quantity.');
    }

    $ownsTransaction = !$pdo->inTransaction();

    if ($ownsTransaction) {
        $pdo->beginTransaction();
    }

    try {
        $item = findCartItemForUpdate($pdo, $userId, $productId);

        if ($item === null) {
            if ($requestedQuantity === 0) {
                if ($ownsTransaction) {
                    $pdo->commit();
                }

                return ['quantity' => 0, 'removed' => true];
            }

            addCartItem($pdo, $userId, $productId);
            $item = findCartItemForUpdate($pdo, $userId, $productId);

            if ($item === null) {
                throw new InvalidArgumentException('The cart item does not exist.');
            }
        }

        $quantity = min($requestedQuantity, (int) $item['stock_quantity']);
        $removed = $quantity === 0;

        if ($removed) {
            deleteCartItem($pdo, $userId, $productId);
        } else {
            updateCartItemQuantity($pdo, $userId, $productId, $quantity);
        }

        if ($ownsTransaction) {
            $pdo->commit();
        }

        return ['quantity' => $quantity, 'removed' => $removed];
    } catch (Throwable $exception) {
        if ($ownsTransaction && $pdo->inTransaction()) {
            $pdo->rollBack();
        }

        throw $exception;
    }
}

function buildCartCheckout(array $cartItems, float $taxRate): array
{
    $checkoutItems = [];
    $subtotalCents = 0;

    foreach ($cartItems as $cartItem) {
        $lineTotalCents = (int) round((float) $cartItem['price'] * 100)
            * (int) $cartItem['quantity'];
        $subtotalCents += $lineTotalCents;
        $checkoutItems[] = [
            'product_id' => (int) $cartItem['product_id'],
            'name' => $cartItem['name'],
            'quantity' => (int) $cartItem['quantity'],
            'line_total' => number_format($lineTotalCents / 100, 2),
        ];
    }

    $taxCents = (int) round($subtotalCents * $taxRate);

    return [
        'items' => $checkoutItems,
        'summary' => [
            'items' => number_format($subtotalCents / 100, 2),
            'tax' => number_format($taxCents / 100, 2),
            'total' => number_format(($subtotalCents + $taxCents) / 100, 2),
        ],
    ];
}
