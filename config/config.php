<?php

// Basic configuration for DB and API security.
// In a real project, secrets should NOT be committed to version control.

return [
    'db' => [
        'host' => '127.0.0.1',
        'dbname' => 'demo_api', // TODO: set the real database name
        'user' => 'root',       // TODO: set the real DB user
        'password' => '',       // TODO: set the real DB password
        'charset' => 'utf8mb4',
    ],
    'security' => [
        // Simple symmetric token used in Authorization: Bearer <token>
        // TODO (ADVANCED): Replace this with a signed token (HMAC or JWT).
        // TODO (ADVANCED): Extend Auth to support asymmetric keys (public/private).
        'api_secret' => 'CHANGE_ME_SUPER_SECRET_TOKEN',
    ],
];


