<?php

// src/config/app.php
// Stores application-wide settings used by authentication services and views.

function appConfig(): array
{
    return [
        'auth' => [
            'cookie_name' => 'meluvfud_session',
            'email_min_length' => 15,
            'email_max_length' => 50,
            'password_min_length' => 8,
            'session_lifetime_seconds' => 3600,
            'session_token_bytes' => 32,
        ],
        'menu' => [
            'items_per_page' => 10,
            'search_debounce_ms' => 750,
            'search_max_length' => 100,
        ],
        'cart' => [
            'tax_rate' => 0.06625,
            'quantity_debounce_ms' => 2000,
        ],
        'emailjs' => [
            'public_key' => (string) (getenv('EMAILJS_PUBLIC_KEY') ?: ''),
            'service_id' => (string) (getenv('EMAILJS_SERVICE_ID') ?: ''),
            'template_id' => (string) (getenv('EMAILJS_TEMPLATE_ID') ?: ''),
        ],
    ];
}

function authConfig(): array
{
    return appConfig()['auth'];
}

function menuConfig(): array
{
    return appConfig()['menu'];
}

function cartConfig(): array
{
    return appConfig()['cart'];
}

function emailJsConfig(): array
{
    return appConfig()['emailjs'];
}

function isValidAuthEmail(string $email): bool
{
    if (str_ends_with($email, '@meluvfud')) {
        $localPart = substr($email, 0, -strlen('@meluvfud'));

        return $localPart !== ''
            && !preg_match('/[\s@]/', $localPart);
    }

    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function assetUrl(string $publicRoot, string $assetPath): string
{
    $filePath = $publicRoot . $assetPath;
    $version = is_file($filePath) ? (string) filemtime($filePath) : '1';

    return $assetPath . '?v=' . rawurlencode($version);
}
