<?php

return [
    /*
    |--------------------------------------------------------------------------
    | JWT Signing Secret
    |--------------------------------------------------------------------------
    |
    | Kunci rahasia HMAC-SHA256 (HS256) untuk menandatangani dan memverifikasi
    | JSON Web Token pada RESTful API VIP Bespoke Travel.
    |
    */
    'secret' => env('JWT_SECRET', env('APP_KEY', 'vip-bespoke-travel-default-jwt-secret-2026')),

    /*
    |--------------------------------------------------------------------------
    | JWT Signing Algorithm
    |--------------------------------------------------------------------------
    */
    'algo' => 'HS256',

    /*
    |--------------------------------------------------------------------------
    | JWT Time-To-Live (dalam detik)
    |--------------------------------------------------------------------------
    |
    | Default: 7200 detik (2 jam), selaras dengan konfigurasi sesi portal VIP.
    |
    */
    'ttl' => (int) env('JWT_TTL', 7200),
];

