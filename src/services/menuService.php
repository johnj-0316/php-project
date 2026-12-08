<?php

// src/services/menuService.php
// Coordinates product browsing, category filtering, availability filters, price
// sorting, and storefront text search.
// Interacts with productRepository.php.

function cleanMenuSearch(string $search): string
{
    $search = preg_replace('/[\x00-\x1F\x7F]/u', ' ', $search) ?? '';
    $search = preg_replace('/\s+/u', ' ', trim($search)) ?? '';
    $maxLength = menuConfig()['search_max_length'];

    return function_exists('mb_substr')
        ? mb_substr($search, 0, $maxLength)
        : substr($search, 0, $maxLength);
}

function getMenuPage(PDO $pdo, int $requestedPage, string $search = ''): array
{
    $itemsPerPage = menuConfig()['items_per_page'];
    $search = cleanMenuSearch($search);
    $totalItems = countAvailableProducts($pdo, $search);
    $totalPages = max(1, (int) ceil($totalItems / $itemsPerPage));
    $currentPage = min(max(1, $requestedPage), $totalPages);
    $offset = ($currentPage - 1) * $itemsPerPage;
    $products = findAvailableProducts($pdo, $itemsPerPage, $offset, $search);

    return [
        'products' => $products,
        'current_page' => $currentPage,
        'total_pages' => $totalPages,
        'total_items' => $totalItems,
        'shown_items' => count($products),
        'search' => $search,
    ];
}
