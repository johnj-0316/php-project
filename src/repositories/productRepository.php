<?php

// src/repositories/productRepository.php
// This functional module will query products and categories, perform catalog
// search/filter/sort queries, and update inventory in PostgreSQL.
// Interacts with db/config/database.php, catalogService.php, and
// checkoutService.php.

function findAvailableProducts(PDO $pdo): array
{
    $statement = $pdo->query(
        "SELECT
            products.id,
            products.name,
            products.description,
            products.price,
            products.stock_quantity,
            products.image_url,
            products.allergen_info,
            categories.name AS category_name
         FROM products
         LEFT JOIN categories ON categories.id = products.category_id
         WHERE products.is_available = TRUE
           AND products.stock_quantity > 0
         ORDER BY categories.display_order, products.name"
    );

    return $statement->fetchAll();
}

