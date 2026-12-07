<?php

// src/services/catalogService.php
// This functional module will coordinate product browsing, category filtering,
// availability filters, price sorting, and storefront text search.
// Interacts with productRepository.php.

function getCatalogProducts(PDO $pdo): array
{
    return findAvailableProducts($pdo);
}

