<?php

#[Attribute]
class Route
{
    public $path;
    public $method;

    public function __construct($path, $method = 'GET')
    {
        $this->path = $path;
        $this->method = $method;
    }
}

class HomeController
{
    #[Route('/')]
    public function index()
    {
        return 'Home page';
    }

    #[Route('/about')]
    public function about()
    {
        return 'About page';
    }

    #[Route('/contact', 'POST')]
    public function contact()
    {
        return 'Contact page';
    }
}

function dispatch($controller, $path, $requestMethod)
{
    $reflection = new ReflectionClass($controller);

    foreach ($reflection->getMethods() as $method) {
        foreach ($method->getAttributes(Route::class) as $attribute) {
            $route = $attribute->newInstance();

            if ($route->path === $path && $route->method === $requestMethod) {
                return $method->invoke($controller);
            }
        }
    }

    return '404 Not Found';
}

$controller = new HomeController();

echo dispatch($controller, '/', 'GET') . PHP_EOL;
echo dispatch($controller, '/about', 'GET') . PHP_EOL;
echo dispatch($controller, '/contact', 'POST') . PHP_EOL;
echo dispatch($controller, '/about', 'POST') . PHP_EOL;
