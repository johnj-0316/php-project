<?php

$projectRoot = dirname(__DIR__, 4);
$publicRoot = dirname(__DIR__, 3);

require_once $projectRoot . '/src/bootstrap.php';

$sessionToken = (string) ($_COOKIE[authConfig()['cookie_name']] ?? '');
$currentUser = getAuthenticatedUser($pdo, $sessionToken);

if ($currentUser === null) {
    header('Location: /views/logic/login.php');
    exit;
}

if ($currentUser['role'] !== 'admin') {
    header('Location: /views/logic/menu.php');
    exit;
}

const PRODUCT_IMAGE_MAX_BYTES = 2 * 1024 * 1024;
const PRODUCT_IMAGE_TYPES = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];

// the photo is stored in the database as a data URI so it survives redeploys
function readUploadedProductImage(?array $upload): string
{
    if ($upload === null || ($upload['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        throw new InvalidArgumentException('Choose a photo for the product.');
    }

    if (
        $upload['error'] === UPLOAD_ERR_INI_SIZE
        || $upload['error'] === UPLOAD_ERR_FORM_SIZE
        || (int) $upload['size'] > PRODUCT_IMAGE_MAX_BYTES
    ) {
        throw new InvalidArgumentException('The photo must be 2 MB or smaller.');
    }

    if ($upload['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($upload['tmp_name'])) {
        throw new InvalidArgumentException('The photo could not be uploaded.');
    }

    $imageInfo = @getimagesize($upload['tmp_name']);
    $mimeType = $imageInfo['mime'] ?? '';

    if (!in_array($mimeType, PRODUCT_IMAGE_TYPES, true)) {
        throw new InvalidArgumentException('The photo must be a JPG, PNG, WebP, or GIF.');
    }

    $contents = file_get_contents($upload['tmp_name']);

    if ($contents === false) {
        throw new InvalidArgumentException('The photo could not be uploaded.');
    }

    return 'data:' . $mimeType . ';base64,' . base64_encode($contents);
}

$categories = findActiveCategories($pdo);
$pageTitle = 'New item | meluvfud';
$formError = null;
$form = [
    'name' => '',
    'category_id' => '',
    'description' => '',
    'price' => '',
    'stock_quantity' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form = [
        'name' => trim((string) ($_POST['name'] ?? '')),
        'category_id' => (string) ($_POST['category_id'] ?? ''),
        'description' => trim((string) ($_POST['description'] ?? '')),
        'price' => trim((string) ($_POST['price'] ?? '')),
        'stock_quantity' => trim((string) ($_POST['stock_quantity'] ?? '')),
    ];

    $categoryId = filter_var($form['category_id'], FILTER_VALIDATE_INT);
    $stockQuantity = filter_var($form['stock_quantity'], FILTER_VALIDATE_INT);
    $categoryIds = array_map('intval', array_column($categories, 'id'));

    try {
        // an oversized request empties $_POST and $_FILES entirely
        if ($_POST === [] && $_FILES === []) {
            throw new InvalidArgumentException('The photo must be 2 MB or smaller.');
        }

        if (
            !in_array($categoryId, $categoryIds, true)
            || $stockQuantity === false || $stockQuantity < 0
            || $form['name'] === '' || strlen($form['name']) > 150
            || !is_numeric($form['price']) || (float) $form['price'] < 0
        ) {
            throw new InvalidArgumentException('Complete the product details correctly.');
        }

        $imageUrl = readUploadedProductImage($_FILES['image'] ?? null);

        createProduct(
            $pdo,
            $categoryId,
            $form['name'],
            $form['description'],
            number_format((float) $form['price'], 2, '.', ''),
            $stockQuantity,
            $imageUrl
        );

        header('Location: /views/logic/admin/products.php');
        exit;
    } catch (InvalidArgumentException $exception) {
        $formError = $exception->getMessage();
    } catch (Throwable $exception) {
        $formError = 'Unable to add the product right now.';
    }
}

require dirname(__DIR__, 2) . '/pages/admin/add.view.php';
