<?php
/**
 * Front Controller
 * Entry point for the application
 */

// Include configuration
require_once '../config/config.php';

// Include core classes
require_once '../app/core/Database.php';
require_once '../app/core/Model.php';
require_once '../app/core/Controller.php';
require_once '../app/core/Router.php';

// Include models
require_once '../app/models/User.php';
require_once '../app/models/Member.php';
require_once '../app/models/Book.php';
require_once '../app/models/Category.php';
require_once '../app/models/Transaction.php';

// Include controllers
require_once '../app/controllers/HomeController.php';
require_once '../app/controllers/AuthController.php';
require_once '../app/controllers/BookController.php';
require_once '../app/controllers/MemberController.php';
require_once '../app/controllers/TransactionController.php';
require_once '../app/controllers/DashboardController.php';

// Initialize router
$router = new Router();

// Define routes
// Home
$router->get('/', 'Home@index');

// Authentication
$router->get('/login', 'Auth@login');
$router->post('/login', 'Auth@login');
$router->get('/register', 'Auth@register');
$router->post('/register', 'Auth@register');
$router->get('/logout', 'Auth@logout');

// Books
$router->get('/books', 'Book@index');
$router->get('/books/{id}', 'Book@show');
$router->get('/books/create', 'Book@create');
$router->post('/books/create', 'Book@create');
$router->get('/books/{id}/edit', 'Book@edit');
$router->post('/books/{id}/edit', 'Book@edit');
$router->get('/books/{id}/delete', 'Book@delete');

// Members
$router->get('/members', 'Member@index');
$router->get('/members/{id}', 'Member@show');
$router->get('/members/{id}/edit', 'Member@edit');
$router->post('/members/{id}/edit', 'Member@edit');

// Transactions
$router->get('/transactions', 'Transaction@index');
$router->get('/transactions/borrow', 'Transaction@borrow');
$router->post('/transactions/borrow', 'Transaction@borrow');
$router->get('/transactions/return', 'Transaction@return');
$router->post('/transactions/return', 'Transaction@return');

// Dashboard
$router->get('/dashboard', 'Dashboard@index');

// Get request URI
$request_uri = $_SERVER['REQUEST_URI'];
$base_path = '/library_mvc_project/';

if (strpos($request_uri, $base_path) === 0) {
    $request_uri = substr($request_uri, strlen($base_path));
}

// Remove query string
$request_uri = strtok($request_uri, '?');

// Dispatch request
$router->dispatch($request_uri, $_SERVER['REQUEST_METHOD']);
?>
