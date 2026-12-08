<?php

// tests/config.test.php
// Verifies authentication configuration values and their validation integration.

require dirname(__DIR__) . '/src/config/app.php';
require dirname(__DIR__) . '/src/services/registerService.php';

function assertConfigValue(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

function expectInvalidRegistration(
    string $email,
    string $password,
    string $expectedMessage
): void {
    try {
        validateRegistrationInput($email, $password);
    } catch (InvalidArgumentException $exception) {
        assertConfigValue(
            $exception->getMessage() === $expectedMessage,
            "Unexpected validation message: {$exception->getMessage()}"
        );

        return;
    }

    throw new RuntimeException('Expected registration validation to fail.');
}

$config = authConfig();
$menuConfig = menuConfig();
$cartConfig = cartConfig();
$emailConfig = emailJsConfig();

assertConfigValue(
    $config['cookie_name'] === 'meluvfud_session',
    'The authentication cookie name is incorrect.'
);
assertConfigValue(
    is_int($config['email_min_length'])
        && $config['email_min_length'] > 0
        && $config['email_max_length'] >= $config['email_min_length'],
    'The configured email length range is invalid.'
);
assertConfigValue(
    is_int($config['password_min_length'])
        && $config['password_min_length'] > 0,
    'The configured password minimum is invalid.'
);
assertConfigValue(
    is_int($config['session_lifetime_seconds'])
        && $config['session_lifetime_seconds'] > 0,
    'The configured session lifetime is invalid.'
);
assertConfigValue(
    is_int($config['session_token_bytes'])
        && $config['session_token_bytes'] >= 16,
    'The configured session token size is too small.'
);
assertConfigValue(
    $menuConfig['items_per_page'] === 10,
    'The configured menu page size must be 10.'
);
assertConfigValue(
    $menuConfig['search_debounce_ms'] === 750,
    'The configured menu search debounce must be 750 milliseconds.'
);
assertConfigValue(
    $menuConfig['search_max_length'] === 100,
    'The configured menu search length must be 100 characters.'
);
assertConfigValue(
    is_float($cartConfig['tax_rate'])
        && $cartConfig['tax_rate'] >= 0,
    'The configured cart tax rate must be a nonnegative decimal.'
);
assertConfigValue(
    $cartConfig['quantity_debounce_ms'] === 2000,
    'The configured cart quantity debounce must be 2000 milliseconds.'
);
assertConfigValue(
    array_keys($emailConfig) === ['public_key', 'service_id', 'template_id'],
    'The EmailJS configuration keys are incomplete.'
);

$emailRangeMessage = "Email must be between {$config['email_min_length']} and "
    . "{$config['email_max_length']} characters.";
$passwordMessage = "Password must be at least {$config['password_min_length']} characters.";

expectInvalidRegistration(
    'a@b.co',
    str_repeat('p', $config['password_min_length']),
    $emailRangeMessage
);
expectInvalidRegistration(
    str_repeat('a', $config['email_max_length']) . '@example.com',
    str_repeat('p', $config['password_min_length']),
    $emailRangeMessage
);
expectInvalidRegistration(
    'valid@example.com',
    str_repeat('p', $config['password_min_length'] - 1),
    $passwordMessage
);

validateRegistrationInput(
    'valid@example.com',
    str_repeat('p', $config['password_min_length'])
);
validateRegistrationInput(
    'administrator@meluvfud',
    str_repeat('p', $config['password_min_length'])
);

echo "Configuration tests passed.\n";
