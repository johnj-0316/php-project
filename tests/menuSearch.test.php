<?php

// tests/menuSearch.test.php
// Verifies server-side menu search normalization and SQL wildcard escaping.

require dirname(__DIR__) . '/src/config/app.php';
require dirname(__DIR__) . '/src/repositories/productRepository.php';
require dirname(__DIR__) . '/src/services/menuService.php';

function assertMenuSearch(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

assertMenuSearch(
    cleanMenuSearch("  spicy\n\t chicken  ") === 'spicy chicken',
    'PHP search cleaning did not normalize whitespace.'
);
assertMenuSearch(
    strlen(cleanMenuSearch(str_repeat('a', 150))) === menuConfig()['search_max_length'],
    'PHP search cleaning did not enforce the configured length.'
);
assertMenuSearch(
    productSearchPattern("50%_off\\today") === '%50\\%\\_off\\\\today%',
    'SQL LIKE wildcard escaping is incorrect.'
);
assertMenuSearch(
    cleanMenuSearch("burger' OR 1=1 --") === "burger' OR 1=1 --",
    'Search text was destructively altered instead of being treated as data.'
);

echo "Menu search PHP tests passed.\n";
