<?php

declare(strict_types=1);

class RouteNotFoundException extends Exception
{
}

class Router
{
    private array $routes = [];

    public function register(string $requestMethod, string $route, callable|array $action): void
    {
        $this->routes[$requestMethod][$route] = $action;
    }

    public function resolve(string $requestUri, string $requestMethod)
    { x
        $route = explode('?', $requestUri)[0];
        $action = $this->routes[$requestMethod][$route] ?? null;

        if (! $action) {
            throw new RouteNotFoundException();
        }

        if (is_callable($action)) {
            return call_user_func($action);
        }

        [$class, $method] = $action;

        if (class_exists($class)) {
            $class = new $class();

            if (method_exists($class, $method)) {
                return call_user_func_array([$class, $method], []);
            }
        }

        throw new RouteNotFoundException();
    }
}

class HomeController
{
    public function index(): string
    {
        return 'Home';
    }
}

$router = new Router();
$router->register('GET', '/', [HomeController::class, 'index']);

echo $router->resolve('/', 'GET');
