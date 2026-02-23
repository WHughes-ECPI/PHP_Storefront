<?php
declare(strict_types=1);

session_start();

require_once __DIR__ . '/../App/Config/config.php';
require_once __DIR__ . '/../App/Config/database.php';
require_once __DIR__ . '/../App/Core/Controller.php';
require_once __DIR__ . '/../App/Core/View.php';

require_once __DIR__ . '/../App/Models/ProductModel.php';
require_once __DIR__ . '/../App/Models/CartModel.php';

require_once __DIR__ . '/../App/Controllers/CatalogController.php';
require_once __DIR__ . '/../App/Controllers/CartController.php';
require_once __DIR__ . '/../App/Controllers/CheckoutController.php';

$route = $_GET['route'] ?? 'catalog';

$routes = [
    'catalog' => [CatalogController::class, 'index'],
    'catalog/add' => [CatalogController::class, 'add'],

    'cart' => [CartController::class, 'index'],
    'cart/update' => [CartController::class, 'update'],
    'cart/remove' => [CartController::class, 'remove'],
    'cart/clear' => [CartController::class, 'clear'],

    'checkout' => [CheckoutController::class, 'index'],
    'checkout/submit' => [CheckoutController::class, 'submit'],
];

if (!isset($routes[$route])) {
    http_response_code(404);
    echo 'Page not found.';
    exit;
}

[$controllerClass, $method] = $routes[$route];
$controller = new $controllerClass();
$controller->$method();