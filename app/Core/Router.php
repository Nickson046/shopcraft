<?php

namespace App\Core;

class Router
{
    private array $routes = [];

    // Register a GET route
    public function get(string $path, string $controller, string $method): void
    {
        $this->routes[] = [
            'path'       => $path,
            'controller' => $controller,
            'method'     => $method,
        ];
    }

    // Match the URL and call the right controller method
    public function dispatch(string $uri): void
    {
        // Strip query string (?foo=bar) from the URI
        $path = parse_url($uri, PHP_URL_PATH);

        foreach ($this->routes as $route) {
            if ($route['path'] === $path) {
                $controllerClass = "App\\Controllers\\" . $route['controller'];
                $controller = new $controllerClass();
                $method = $route['method'];
                $controller->$method();
                return;
            }
        }

        // No route matched — show 404
        http_response_code(404);
        echo "<h1>404 — Page not found</h1>";
    }
}