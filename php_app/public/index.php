<?php

require_once __DIR__ . '/../vendor/autoload.php';

session_start();

// Autoloader for our app classes (simple PSR-4 like)
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/../app/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

use App\Core\Router;

$router = new Router();

// Routes
// Auth
$router->get('/', 'AuthController@login'); // Default to login
$router->get('/login', 'AuthController@login');
$router->post('/login', 'AuthController@authenticate');
$router->get('/register', 'AuthController@register');
$router->post('/register', 'AuthController@store');
$router->get('/logout', 'AuthController@logout');

// Dashboard
$router->get('/dashboard', 'DashboardController@index');

// Couple Linking
$router->get('/couple', 'CoupleController@index');
$router->post('/couple/create', 'CoupleController@create');
$router->post('/couple/join', 'CoupleController@join');

// Transactions
$router->get('/transactions', 'TransactionController@index');
$router->get('/transactions/create', 'TransactionController@create');
$router->post('/transactions/store', 'TransactionController@store');
$router->get('/transactions/delete', 'TransactionController@delete'); // Should be POST/DELETE but simplified for now

// Categories
$router->get('/categories', 'CategoryController@index');
$router->post('/categories/store', 'CategoryController@store');
$router->get('/categories/delete', 'CategoryController@delete');

// Budgets
$router->get('/budgets', 'BudgetController@index');
$router->post('/budgets/store', 'BudgetController@store');

// Reports
$router->get('/reports/pdf', 'ReportController@pdf');

// Dispatch
$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);
