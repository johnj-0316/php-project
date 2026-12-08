<?php

// public/views/logic/admin/products.php
// GET: prepares the admin product list and renders ../../pages/admin/products.view.php.
// POST: accepts authenticated admin product stock and detail updates as JSON.
// Interacts with menuService.php, productRepository.php, and admin-products.js.

$projectRoot = dirname(__DIR__, 4);
$publicRoot = dirname(__DIR__, 3);

require_once $projectRoot . '/src/bootstrap.php';

$sessionToken = (string) ($_COOKIE[authConfig()['cookie_name']] ?? '');
$currentUser = getAuthenticatedUser($pdo, $sessionToken);
$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';

if ($isPost) {
    header('Content-Type: application/json');
}

if ($currentUser === null) {
    if (!$isPost) {
        header('Location: /views/logic/login.php');
        exit;
    }

    http_response_code(401);
    echo json_encode(['success' => false, 'requires_login' => true]);
    exit;
}

if ($currentUser['role'] !== 'admin') {
    if (!$isPost) {
        header('Location: /views/logic/menu.php');
        exit;
    }

    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Admin access is required.']);
    exit;
}

// display

if (!$isPost) {
    $requestedPage = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
    $menuPage = getAdminMenuPage(
        $pdo,
        $requestedPage === false || $requestedPage === null ? 1 : $requestedPage,
        (string) ($_GET['search'] ?? '')
    );
    $categories = findActiveCategories($pdo);
    $products = $menuPage['products'];
    $totalItems = $menuPage['total_items'];
    $shownItems = $menuPage['shown_items'];
    $search = $menuPage['search'];
    $pagination = buildMenuPagination(
        $menuPage['current_page'],
        $menuPage['total_pages'],
        $search
    );
    $pageTitle = 'Products | meluvfud';

    require dirname(__DIR__, 2) . '/pages/admin/products.view.php';
    exit;
}

// writes

$action = (string) ($_POST['action'] ?? '');
$productId = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);

try {
    if ($productId === false || $productId === null || $productId < 1) {
        throw new InvalidArgumentException('Select a valid product.');
    }

    if ($action === 'delete_product') {
        softDeleteProduct($pdo, $productId);
        echo json_encode(['success' => true]);
        exit;
    }

    if ($action === 'adjust_stock') {
        $change = filter_input(INPUT_POST, 'change', FILTER_VALIDATE_INT);

        if (!in_array($change, [-1, 1], true)) {
            throw new InvalidArgumentException('Select a valid stock change.');
        }

        $stock = adjustProductStock($pdo, $productId, $change);
        echo json_encode(['success' => true, 'stock_quantity' => $stock]);
        exit;
    }

    if ($action !== 'update_product') {
        throw new InvalidArgumentException('Select a valid product action.');
    }

    $categoryId = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);
    $stockQuantity = filter_input(INPUT_POST, 'stock_quantity', FILTER_VALIDATE_INT);
    $name = trim((string) ($_POST['name'] ?? ''));
    $description = trim((string) ($_POST['description'] ?? ''));
    $price = trim((string) ($_POST['price'] ?? ''));
    $imageUrl = trim((string) ($_POST['image_url'] ?? ''));

    if (
        $categoryId === false || $categoryId === null || $categoryId < 1
        || $stockQuantity === false || $stockQuantity === null || $stockQuantity < 0
        || $name === '' || strlen($name) > 150
        || !is_numeric($price) || (float) $price < 0
    ) {
        throw new InvalidArgumentException('Complete the product details correctly.');
    }

    $product = updateProductDetails(
        $pdo,
        $productId,
        $categoryId,
        $name,
        $description,
        number_format((float) $price, 2, '.', ''),
        $stockQuantity,
        $imageUrl
    );

    echo json_encode(['success' => true, 'product' => $product]);
} catch (InvalidArgumentException $exception) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => $exception->getMessage()]);
} catch (Throwable $exception) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Unable to update the product.']);
}
