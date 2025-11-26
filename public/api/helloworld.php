<?php

// Simple autoload for this small example project.
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/../../src/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

header('Content-Type: application/json; charset=utf-8');

// This endpoint is intentionally left without authentication and DB access
// so students can easily verify the API is alive.

/**
 * @api {get} /helloworld Saludo de la API
 * @apiName HelloWorld
 * @apiGroup Status
 * @apiSuccess {String} message Mensaje de bienvenida
 */

echo json_encode([
    'message' => 'Bienvenido a la API de ejemplo',
]);


