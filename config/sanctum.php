<?php

return [
    'stateful' => explode(',', env('SANCTUM_STATEFUL_DOMAINS', 'localhost,127.0.0.1')),
    'guard'    => ['web'],
    'expiration' => null,
    'middleware' => [
        'verify_csrf_token' => Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
        'encrypt_cookies'   => Illuminate\Cookie\Middleware\EncryptCookies::class,
    ],
];
