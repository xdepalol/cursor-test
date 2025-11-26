<?php

use App\Security\Auth;
use App\Service\ProductService;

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

$config = require __DIR__ . '/../../config/config.php';
$auth = new Auth($config);

$service = new ProductService();
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

/**
 * @api {get} /product Listar productos
 * @apiName ListProducts
 * @apiGroup Product
 * @apiHeader {String} Authorization Token de acceso en formato "Bearer &lt;token&gt;"
 * @apiSuccess {Object[]} products Lista de productos
 * @apiSuccess {Number} products.id ID del producto
 * @apiSuccess {String} products.name Nombre del producto
 */

/**
 * @api {get} /product/:id Mostrar producto
 * @apiName ShowProduct
 * @apiGroup Product
 * @apiHeader {String} Authorization Token de acceso en formato "Bearer &lt;token&gt;"
 * @apiParam {Number} id ID del producto
 * @apiSuccess {Number} id ID del producto
 * @apiSuccess {String} name Nombre del producto
 * @apiError 404 El producto no existe
 */

/**
 * @api {post} /product Crear producto
 * @apiName CreateProduct
 * @apiGroup Product
 * @apiHeader {String} Authorization Token de acceso en formato "Bearer &lt;token&gt;"
 * @apiBody {String} name Nombre del producto
 * @apiSuccess {Number} id ID del nuevo producto
 * @apiSuccess {String} name Nombre del producto creado
 * @apiError 400 El cuerpo de la petición no es JSON válido
 * @apiError 422 Errores de validación en los datos enviados
 */

// TODO (CRUD EXTENSION, ADVANCED):
// - @api {put} /product/:id Actualizar producto
// - @api {delete} /product/:id Eliminar producto

switch ($method) {
    case 'GET':
        if ($id === null) {
            $products = $service->listProducts();
            echo json_encode(['products' => $products]);
        } else {
            $product = $service->getProduct($id);
            if ($product === null) {
                http_response_code(404);
                echo json_encode(['error' => 'Product not found']);
            } else {
                echo json_encode($product);
            }
        }
        break;

    case 'POST':
        // Check authentication **only for write operations**.
        // This allows students to test GET endpoints without a token,
        // while requiring a valid token for creating data.
        if (!$auth->checkAuthorization()) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized']);
            break;
        }

        $rawBody = file_get_contents('php://input');
        $data = json_decode($rawBody, true);

        if ($data === null && json_last_error() !== JSON_ERROR_NONE) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid JSON body']);
            break;
        }

        [$ok, $result] = $service->createProduct(is_array($data) ? $data : []);

        if (!$ok) {
            http_response_code(422);
            echo json_encode(['errors' => $result]);
            break;
        }

        http_response_code(201);
        echo json_encode($result);
        break;

    // TODO (CRUD EXTENSION): Implement PUT for updating a product.
    case 'PUT':
        http_response_code(501);
        echo json_encode(['error' => 'PUT /product not implemented yet.']);
        break;

    // TODO (CRUD EXTENSION): Implement DELETE for deleting a product.
    case 'DELETE':
        http_response_code(501);
        echo json_encode(['error' => 'DELETE /product not implemented yet.']);
        break;

    default:
        http_response_code(405);
        header('Allow: GET, POST, PUT, DELETE');
        echo json_encode(['error' => 'Method not allowed']);
        break;
}


