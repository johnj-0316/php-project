<?php

// public/views/logic/menu.php
// Prepares the menu page and renders pages/menu.view.php.
// Interacts with ../../../src/bootstrap.php and ../pages/menu.view.php.

$projectRoot = dirname(__DIR__, 3);
$publicRoot = dirname(__DIR__, 2);

require_once $projectRoot . '/src/bootstrap.php';

// user session

$sessionToken = (string) ($_COOKIE[authConfig()['cookie_name']] ?? '');
$currentUser = getAuthenticatedUser($pdo, $sessionToken);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');

    if ($currentUser === null) {
        http_response_code(401);
        echo json_encode(['success' => false, 'requires_login' => true]);
        exit;
    }

    $productId = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);

    try {
        $quantity = addProductToCart(
            $pdo,
            (int) $currentUser['id'],
            $productId === false || $productId === null ? 0 : $productId
        );

        echo json_encode(['success' => true, 'quantity' => $quantity]);
    } catch (InvalidArgumentException $exception) {
        http_response_code(422);
        echo json_encode(['success' => false, 'message' => $exception->getMessage()]);
    } catch (Throwable $exception) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Unable to update the cart.']);
    }

    exit;
}

$cartQuantities = $currentUser === null
    ? []
    : getUserCartQuantities($pdo, (int) $currentUser['id']);
$cartProductIds = array_keys($cartQuantities);

// pagination variables

$requestedPage = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
$search = cleanMenuSearch((string) ($_GET['search'] ?? ''));
$menuPage = getMenuPage(
    $pdo,
    $requestedPage === false || $requestedPage === null ? 1 : $requestedPage,
    $search
);
$products = $menuPage['products'];
$currentPage = $menuPage['current_page'];
$totalPages = $menuPage['total_pages'];
$totalItems = $menuPage['total_items'];
$shownItems = $menuPage['shown_items'];
$search = $menuPage['search'];
$pageUrl = static function (int $page) use ($search): string {
    $query = ['page' => $page];

    if ($search !== '') {
        $query['search'] = $search;
    }

    return '?' . http_build_query($query);
};
$pagination = [
    'is_visible' => $totalPages > 1,
    'previous_url' => $currentPage > 1
        ? $pageUrl($currentPage - 1)
        : null,
    'pages' => [],
    'next_url' => $currentPage < $totalPages
        ? $pageUrl($currentPage + 1)
        : null,
];

for ($page = 1; $page <= $totalPages; $page++) {
    $pagination['pages'][] = [
        'number' => $page,
        'url' => $pageUrl($page),
        'is_current' => $page === $currentPage,
    ];
}

$pageTitle = 'meluvfud';

require dirname(__DIR__) . '/pages/menu.view.php';
