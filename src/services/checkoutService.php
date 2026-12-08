<?php

// src/services/checkoutService.php
// Validates carts, recalculates totals, verifies stock, and creates orders with
// inventory updates in one transaction.
// Interacts with productRepository.php, customerRepository.php, and
// orderRepository.php.

function createCheckoutOrder(PDO $pdo, int $userId, float $taxRate): array
{
    if ($userId < 1 || $taxRate < 0) {
        throw new InvalidArgumentException('Invalid checkout request.');
    }

    $ownsTransaction = !$pdo->inTransaction();

    if ($ownsTransaction) {
        $pdo->beginTransaction();
    }

    try {
        $cartItems = findCheckoutCartForUpdate($pdo, $userId);

        if ($cartItems === []) {
            throw new InvalidArgumentException('Your cart is empty.');
        }

        foreach ($cartItems as $item) {
            if ((int) $item['quantity'] > (int) $item['stock_quantity']) {
                throw new InvalidArgumentException(
                    $item['name'] . ' no longer has enough stock.'
                );
            }
        }

        $customerId = (int) $cartItems[0]['customer_id'];
        $email = (string) $cartItems[0]['email'];
        $orderId = insertOrder(
            $pdo,
            $customerId,
            $taxRate
        );
        $notificationItems = [];
        $subtotalCents = 0;

        foreach ($cartItems as $item) {
            $quantity = (int) $item['quantity'];
            $unitPriceCents = (int) round((float) $item['price'] * 100);
            $lineTotalCents = $unitPriceCents * $quantity;
            $subtotalCents += $lineTotalCents;

            insertOrderItem(
                $pdo,
                $orderId,
                (int) $item['product_id'],
                number_format($unitPriceCents / 100, 2, '.', ''),
                $quantity
            );
            reduceProductStock($pdo, (int) $item['product_id'], $quantity);

            $notificationItems[] = sprintf(
                '%s x %d — $%s',
                (string) $item['name'],
                $quantity,
                number_format($lineTotalCents / 100, 2, '.', '')
            );
        }

        $taxCents = (int) round($subtotalCents * $taxRate);
        $totalCents = $subtotalCents + $taxCents;

        $adminEmails = findAdminEmails($pdo);

        createOrderNotification($pdo, $orderId, $email);

        foreach ($adminEmails as $adminEmail) {
            createOrderNotification($pdo, $orderId, $adminEmail, 'admin_order');
        }

        clearCustomerCart($pdo, $customerId);
        if ($ownsTransaction) {
            $pdo->commit();
        }

        $cost = [
            'subtotal' => number_format($subtotalCents / 100, 2, '.', ''),
            'tax' => number_format($taxCents / 100, 2, '.', ''),
            'total' => number_format($totalCents / 100, 2, '.', ''),
        ];
        $adminNotifications = [];

        // same keys as the customer email so one EmailJS template can serve both
        foreach ($adminEmails as $adminEmail) {
            $adminNotifications[] = [
                'order_id' => (string) $orderId,
                'customer_email' => $email,
                'to_email' => $adminEmail,
                'order_items' => implode("\n", $notificationItems),
                'cost' => $cost,
            ];
        }

        return [
            'order_id' => (string) $orderId,
            'customer_email' => $email,
            'to_email' => $email,
            'order_items' => implode("\n", $notificationItems),
            'cost' => $cost,
            'admin_notifications' => $adminNotifications,
        ];
    } catch (Throwable $exception) {
        if ($ownsTransaction && $pdo->inTransaction()) {
            $pdo->rollBack();
        }

        throw $exception;
    }
}

