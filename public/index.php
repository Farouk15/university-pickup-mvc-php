<?php
session_start();
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../app/models/Vendor.php';
require_once __DIR__ . '/../app/models/Cart.php';
require_once __DIR__ . '/../app/controllers/BaseController.php';
require_once __DIR__ . '/../app/controllers/HomeController.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/VendorController.php';
require_once __DIR__ . '/../app/controllers/CartController.php';
require_once __DIR__ . '/../app/controllers/AdminController.php';
require_once __DIR__ . '/../app/controllers/AboutController.php';

$route = $_GET['route'] ?? 'home';
$method = $_SERVER['REQUEST_METHOD'];

switch ($route) {
    case 'home': (new HomeController())->index(); break;
    case 'login': $method === 'POST' ? (new AuthController())->loginPost() : (new AuthController())->login(); break;
    case 'signup': $method === 'POST' ? (new AuthController())->signupPost() : (new AuthController())->signup(); break;
    case 'logout': (new AuthController())->logout(); break;
    case 'vendor': (new VendorController())->show((int)($_GET['id'] ?? 0)); break;
    case 'cart': (new CartController())->index(); break;
    case 'cart.add': (new CartController())->add(); break;
    case 'cart.remove': (new CartController())->remove(); break;
    case 'checkout': $method === 'POST' ? (new CartController())->placeOrder() : (new CartController())->checkout(); break;
    case 'admin': (new AdminController())->index(); break;
    case 'admin.toggle': (new AdminController())->toggleVendor(); break;
    case 'about': (new AboutController())->index(); break;
    default: http_response_code(404); (new BaseController())->view('home/404', ['title' => 'Page Not Found']);
}
