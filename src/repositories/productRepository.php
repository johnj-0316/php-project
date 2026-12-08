<?php

// src/repositories/productRepository.php
// This functional module will query products and categories, perform menu
// search/filter/sort queries, and update inventory in PostgreSQL.
// Interacts with db/config/database.php, menuService.php, and
// checkoutService.php.

function productSearchPattern(string $search): string
{
    $escapedSearch = str_replace(
        ['\\', '%', '_'],
        ['\\\\', '\\%', '\\_'],
        $search
    );

    return '%' . $escapedSearch . '%';
}

function countAvailableProducts(PDO $pdo, string $search = ''): int
{
    $searchCondition = $search === ''
        ? ''
        : " AND (
                products.name ILIKE :name_search ESCAPE E'\\\\'
                OR products.description ILIKE :description_search ESCAPE E'\\\\'
            )";

    $statement = $pdo->prepare(
        "SELECT COUNT(*)
         FROM products
         WHERE products.is_available = TRUE
           AND products.stock_quantity > 0{$searchCondition}"
    );

    if ($search !== '') {
        $pattern = productSearchPattern($search);
        $statement->bindValue('name_search', $pattern);
        $statement->bindValue('description_search', $pattern);
    }

    $statement->execute();

    return (int) $statement->fetchColumn();
}

function findAvailableProducts(
    PDO $pdo,
    int $limit,
    int $offset,
    string $search = ''
): array
{
    $searchCondition = $search === ''
        ? ''
        : " AND (
                products.name ILIKE :name_search ESCAPE E'\\\\'
                OR products.description ILIKE :description_search ESCAPE E'\\\\'
            )";
    $statement = $pdo->prepare(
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
         {$searchCondition}
         ORDER BY categories.display_order, products.name
         LIMIT :limit
         OFFSET :offset"
    );

    if ($search !== '') {
        $pattern = productSearchPattern($search);
        $statement->bindValue('name_search', $pattern);
        $statement->bindValue('description_search', $pattern);
    }

    $statement->bindValue('limit', $limit, PDO::PARAM_INT);
    $statement->bindValue('offset', $offset, PDO::PARAM_INT);
    $statement->execute();

    return $statement->fetchAll();
}

