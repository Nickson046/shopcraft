<?php

session_start();

// Autoloader — automatically loads any class file we need
spl_autoload_register(function ($class) {
    $file = __DIR__ . '/../' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

// Boot the router
$router = new App\Core\Router();

// Define your routes here
$router->get('/', 'HomeController', 'index');
$router->get('/products', 'ProductController', 'index');
$router->get('/products/show', 'ProductController', 'show');
$router->get('/cart', 'CartController', 'index');
$router->get('/cart/add', 'CartController', 'add');
$router->get('/cart/remove', 'CartController', 'remove');

// Run — match the current URL and call the right controller
$router->dispatch($_SERVER['REQUEST_URI']);