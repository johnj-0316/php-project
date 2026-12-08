<?php

// src/services/menuService.php
// Coordinates product browsing, category filtering, availability filters, price
// sorting, and storefront text search.
// Interacts with productRepository.php.

function getMenuProducts(PDO $pdo): array
{
    return findAvailableProducts($pdo);
}
