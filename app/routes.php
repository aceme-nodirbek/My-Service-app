<?php
declare(strict_types=1);

use App\Controllers\AccountController;
use App\Controllers\AdminController;
use App\Controllers\AuthController;
use App\Controllers\CartController;
use App\Controllers\CatalogController;
use App\Controllers\ContactController;
use App\Controllers\HomeController;
use App\Router;

/** @var Router $router */

$router->get('/', [HomeController::class, 'index']);
$router->get('/services', [CatalogController::class, 'index']);
$router->get('/services/{slug}', [CatalogController::class, 'show']);

$router->get('/register', [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'register']);
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->post('/logout', [AuthController::class, 'logout']);

$router->get('/cart', [CartController::class, 'index']);
$router->post('/cart/add', [CartController::class, 'add']);
$router->post('/cart/update', [CartController::class, 'update']);
$router->post('/cart/remove', [CartController::class, 'remove']);
$router->post('/checkout', [CartController::class, 'checkout']);

$router->get('/account', [AccountController::class, 'index']);
$router->get('/account/orders/{id}', [AccountController::class, 'showOrder']);
$router->post('/account/password', [AccountController::class, 'updatePassword']);

$router->get('/contact', [ContactController::class, 'show']);
$router->post('/contact', [ContactController::class, 'submit']);

$router->get('/admin', [AdminController::class, 'dashboard']);
$router->get('/admin/services', [AdminController::class, 'services']);
$router->get('/admin/services/new', [AdminController::class, 'createService']);
$router->post('/admin/services', [AdminController::class, 'storeService']);
$router->get('/admin/services/{id}/edit', [AdminController::class, 'editService']);
$router->post('/admin/services/{id}', [AdminController::class, 'updateService']);
$router->post('/admin/services/{id}/toggle', [AdminController::class, 'toggleService']);
$router->post('/admin/services/{id}/delete', [AdminController::class, 'deleteService']);
$router->get('/admin/orders', [AdminController::class, 'orders']);
$router->get('/admin/orders/{id}', [AdminController::class, 'showOrder']);
$router->post('/admin/orders/{id}/status', [AdminController::class, 'updateOrderStatus']);
$router->get('/admin/users', [AdminController::class, 'users']);
$router->post('/admin/users/{id}/role', [AdminController::class, 'updateUserRole']);
$router->get('/admin/messages', [AdminController::class, 'messages']);
$router->post('/admin/messages/{id}/toggle', [AdminController::class, 'toggleMessage']);
$router->post('/admin/messages/{id}/delete', [AdminController::class, 'deleteMessage']);
