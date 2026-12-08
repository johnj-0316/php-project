<?php

function productSearchPattern(string $search): string
{
    $escapedSearch = str_replace(
        ['\\', '%', '_'],
        ['\\\\', '\\%', '\\_'],
        $search
    );

    return '%' . $escapedSearch . '%';
}

// empty when there is no search; otherwise an AND clause for bindProductSearch()
function productSearchCondition(string $search): string
{
    if ($search === '') {
        return '';
    }

    return " AND (
        products.name ILIKE :name_search ESCAPE E'\\\\'
        OR products.description ILIKE :description_search ESCAPE E'\\\\'
    )";
}

function bindProductSearch(PDOStatement $statement, string $search): void
{
    if ($search === '') {
        return;
    }

    $pattern = productSearchPattern($search);
    $statement->bindValue('name_search', $pattern);
    $statement->bindValue('description_search', $pattern);
}

function countAvailableProducts(PDO $pdo, string $search = ''): int
{
    $searchCondition = productSearchCondition($search);
    $statement = $pdo->prepare(
        "SELECT COUNT(*)
         FROM products
         WHERE products.is_available = TRUE
           AND products.stock_quantity > 0{$searchCondition}"
    );

    bindProductSearch($statement, $search);

    $statement->execute();

    return (int) $statement->fetchColumn();
}

function findAvailableProducts(
    PDO $pdo,
    int $limit,
    int $offset,
    string $search = ''
): array {
    $searchCondition = productSearchCondition($search);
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

    bindProductSearch($statement, $search);

    $statement->bindValue('limit', $limit, PDO::PARAM_INT);
    $statement->bindValue('offset', $offset, PDO::PARAM_INT);
    $statement->execute();

    return $statement->fetchAll();
}

function countAdminProducts(PDO $pdo, string $search = ''): int
{
    $searchCondition = productSearchCondition($search);
    $statement = $pdo->prepare(
        "SELECT COUNT(*)
         FROM products
         WHERE products.deleted_at IS NULL{$searchCondition}"
    );

    bindProductSearch($statement, $search);

    $statement->execute();

    return (int) $statement->fetchColumn();
}

function findAdminProducts(
    PDO $pdo,
    int $limit,
    int $offset,
    string $search = ''
): array {
    $searchCondition = productSearchCondition($search);
    $statement = $pdo->prepare(
        "SELECT
            products.id,
            products.category_id,
            products.name,
            products.description,
            products.price,
            products.stock_quantity,
            products.image_url,
            categories.name AS category_name
         FROM products
         LEFT JOIN categories ON categories.id = products.category_id
         WHERE products.deleted_at IS NULL{$searchCondition}
         ORDER BY categories.display_order, products.name
         LIMIT :limit
         OFFSET :offset"
    );

    bindProductSearch($statement, $search);

    $statement->bindValue('limit', $limit, PDO::PARAM_INT);
    $statement->bindValue('offset', $offset, PDO::PARAM_INT);
    $statement->execute();

    return $statement->fetchAll();
}

function findActiveCategories(PDO $pdo): array
{
    return $pdo->query(
        "SELECT id, name
         FROM categories
         WHERE is_active = TRUE
         ORDER BY display_order, name"
    )->fetchAll();
}

function adjustProductStock(PDO $pdo, int $productId, int $change): int
{
    $statement = $pdo->prepare(
        "UPDATE products
         SET stock_quantity = GREATEST(0, stock_quantity + :change),
             is_available = GREATEST(0, stock_quantity + :availability_change) > 0
         WHERE id = :product_id
           AND deleted_at IS NULL
         RETURNING stock_quantity"
    );
    $statement->execute([
        'product_id' => $productId,
        'change' => $change,
        'availability_change' => $change,
    ]);
    $stock = $statement->fetchColumn();

    if ($stock === false) {
        throw new InvalidArgumentException('The product does not exist.');
    }

    return (int) $stock;
}

function updateProductDetails(
    PDO $pdo,
    int $productId,
    int $categoryId,
    string $name,
    string $description,
    string $price,
    int $stockQuantity,
    string $imageUrl
): array {
    $statement = $pdo->prepare(
        "UPDATE products
         SET category_id = :category_id,
             name = :name,
             description = :description,
             price = :price,
             stock_quantity = :stock_quantity,
             image_url = :image_url,
             is_available = :availability_stock > 0
         WHERE id = :product_id
           AND deleted_at IS NULL
         RETURNING id, name, price, stock_quantity, image_url"
    );
    $statement->execute([
        'product_id' => $productId,
        'category_id' => $categoryId,
        'name' => $name,
        'description' => $description,
        'price' => $price,
        'stock_quantity' => $stockQuantity,
        'image_url' => $imageUrl,
        'availability_stock' => $stockQuantity,
    ]);
    $product = $statement->fetch();

    if ($product === false) {
        throw new InvalidArgumentException('The product does not exist.');
    }

    return $product;
}

function createProduct(
    PDO $pdo,
    int $categoryId,
    string $name,
    string $description,
    string $price,
    int $stockQuantity,
    string $imageUrl
): int {
    $statement = $pdo->prepare(
        "INSERT INTO products (
            category_id,
            name,
            description,
            price,
            stock_quantity,
            image_url,
            is_available
         )
         VALUES (
            :category_id,
            :name,
            :description,
            :price,
            :stock_quantity,
            :image_url,
            :availability_stock > 0
         )
         RETURNING id"
    );
    $statement->execute([
        'category_id' => $categoryId,
        'name' => $name,
        'description' => $description,
        'price' => $price,
        'stock_quantity' => $stockQuantity,
        'image_url' => $imageUrl,
        'availability_stock' => $stockQuantity,
    ]);

    return (int) $statement->fetchColumn();
}

// soft delete: keeps the row for order history; a trigger clears it from carts

function softDeleteProduct(PDO $pdo, int $productId): void
{
    $statement = $pdo->prepare(
        "UPDATE products
         SET deleted_at = CURRENT_TIMESTAMP,
             is_available = FALSE
         WHERE id = :product_id
           AND deleted_at IS NULL
         RETURNING id"
    );
    $statement->execute(['product_id' => $productId]);

    if ($statement->fetchColumn() === false) {
        throw new InvalidArgumentException('The product does not exist.');
    }
}
