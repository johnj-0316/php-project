<?php

// public/views/logic/customer.php
// Loads and updates the authenticated customer's billing address, then renders
// ../pages/customer.view.php.
// Interacts with customerRepository.php and authenticated-header.php.

$projectRoot = dirname(__DIR__, 3);
$publicRoot = dirname(__DIR__, 2);

require_once $projectRoot . '/src/bootstrap.php';

$sessionToken = (string) ($_COOKIE[authConfig()['cookie_name']] ?? '');
$currentUser = getAuthenticatedUser($pdo, $sessionToken);

if ($currentUser === null) {
    header('Location: /views/logic/login.php');
    exit;
}

$pageTitle = 'Customer details | meluvfud';
$formError = null;
$formSuccess = null;
$address = findCustomerAddressByUser($pdo, (int) $currentUser['id']) ?? [];
$formValues = [
    'address_line_1' => (string) ($address['address_line_1'] ?? ''),
    'address_line_2' => (string) ($address['address_line_2'] ?? ''),
    'city' => (string) ($address['city'] ?? ''),
    'state' => (string) ($address['state'] ?? ''),
    'postal_code' => (string) ($address['postal_code'] ?? ''),
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($formValues as $field => $value) {
        $formValues[$field] = trim((string) ($_POST[$field] ?? ''));
    }

    if (
        $formValues['address_line_1'] === ''
        || $formValues['city'] === ''
        || $formValues['state'] === ''
        || $formValues['postal_code'] === ''
    ) {
        $formError = 'Complete all required billing address fields.';
    } else {
        try {
            saveCustomerAddress(
                $pdo,
                (int) $currentUser['id'],
                $formValues['address_line_1'],
                $formValues['address_line_2'],
                $formValues['city'],
                $formValues['state'],
                $formValues['postal_code']
            );
            $savedAddress = findCustomerAddressByUser(
                $pdo,
                (int) $currentUser['id']
            );

            if ($savedAddress === null) {
                throw new RuntimeException('The saved billing address could not be loaded.');
            }

            foreach (array_keys($formValues) as $field) {
                $formValues[$field] = (string) ($savedAddress[$field] ?? '');
            }

            $formSuccess = 'Billing address saved.';
        } catch (Throwable $exception) {
            $formError = 'Unable to save the billing address right now.';
        }
    }
}

require dirname(__DIR__) . '/pages/customer.view.php';
