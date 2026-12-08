<?php

// public/views/logic/checkout.php
// Accepts authenticated order-placement requests and returns the completed order
// payload used by EmailJS.
// Interacts with ../../../src/services/checkoutService.php and checkout.js.

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Checkout only accepts POST requests.',
    ]);
    exit;
}

$projectRoot = dirname(__DIR__, 3);

require_once $projectRoot . '/src/bootstrap.php';

$sessionToken = (string) ($_COOKIE[authConfig()['cookie_name']] ?? '');
$currentUser = getAuthenticatedUser($pdo, $sessionToken);

if ($currentUser === null) {
    http_response_code(401);
    echo json_encode(['success' => false, 'requires_login' => true]);
    exit;
}

try {
    $order = createCheckoutOrder(
        $pdo,
        (int) $currentUser['id'],
        cartConfig()['tax_rate']
    );

    echo json_encode(['success' => true, 'order' => $order]);
} catch (InvalidArgumentException $exception) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => $exception->getMessage()]);
} catch (Throwable $exception) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Unable to place the order.']);
}
