<?php

// public/views/logic/cart.php
// Prepares the cart page and renders ../pages/cart.view.php.
// Interacts with ../../components/cart-item.php, ../../assets/js/cart.js, and checkout.php.

$projectRoot = dirname(__DIR__, 3);
$publicRoot = dirname(__DIR__, 2);

require_once $projectRoot . '/src/bootstrap.php';

$sessionToken = (string) ($_COOKIE[authConfig()['cookie_name']] ?? '');
$currentUser = getAuthenticatedUser($pdo, $sessionToken);

// unauthorized. redirect to login

if ($currentUser === null) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        header('Content-Type: application/json');
        http_response_code(401);
        echo json_encode(['success' => false, 'requires_login' => true]);
        exit;
    }

    header('Location: /views/logic/login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');

    if (($_POST['action'] ?? '') === 'place_order') {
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

        exit;
    }

    $productId = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
    $quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);

    try {
        $cartUpdate = setCartItemQuantity(
            $pdo,
            (int) $currentUser['id'],
            $productId === false || $productId === null ? 0 : $productId,
            $quantity === false || $quantity === null ? -1 : $quantity
        );
        $updatedCartItems = getUserCartItems($pdo, (int) $currentUser['id']);
        $updatedCheckout = buildCartCheckout(
            $updatedCartItems,
            cartConfig()['tax_rate']
        );
        $updatedLine = null;

        foreach ($updatedCheckout['items'] as $checkoutItem) {
            if ($checkoutItem['product_id'] === $productId) {
                $updatedLine = $checkoutItem;
                break;
            }
        }

        echo json_encode([
            'success' => true,
            'quantity' => $cartUpdate['quantity'],
            'removed' => $cartUpdate['removed'],
            'line_total' => $updatedLine['line_total'] ?? '0.00',
            'summary' => $updatedCheckout['summary'],
        ]);
    } catch (InvalidArgumentException $exception) {
        http_response_code(422);
        echo json_encode(['success' => false, 'message' => $exception->getMessage()]);
    } catch (Throwable $exception) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Unable to update the cart.']);
    }

    exit;
}

// cart calculations. tax is in config

$pageTitle = 'Your cart | meluvfud';
$cartItems = getUserCartItems($pdo, (int) $currentUser['id']);
$checkout = buildCartCheckout($cartItems, cartConfig()['tax_rate']);
$checkoutItems = $checkout['items'];
$checkoutSummary = $checkout['summary'];

require dirname(__DIR__) . '/pages/cart.view.php';
