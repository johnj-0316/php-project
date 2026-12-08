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
    ];
}

function authConfig(): array
{
    return appConfig()['auth'];
}
