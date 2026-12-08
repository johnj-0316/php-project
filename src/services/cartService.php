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
