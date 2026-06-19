<?php

namespace App\Core;

class Router
{
    private array $routes = [];
    private array $middleware = [];

    public function get(string $path, array $handler, array $middleware = []): void
    {
        $this->addRoute('GET', $path, $handler, $middleware);
    }

    public function post(string $path, array $handler, array $middleware = []): void
    {
        $this->addRoute('POST', $path, $handler, $middleware);
    }

    public function put(string $path, array $handler, array $middleware = []): void
    {
        $this->addRoute('PUT', $path, $handler, $middleware);
    }

    public function delete(string $path, array $handler, array $middleware = []): void
    {
        $this->addRoute('DELETE', $path, $handler, $middleware);
    }

    private function addRoute(string $method, string $path, array $handler, array $middleware): void
    {
        $pattern = $this->pathToRegex($path);
        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'pattern' => $pattern,
            'handler' => $handler,
            'middleware' => $middleware,
        ];
    }

    private function pathToRegex(string $path): string
    {
        $pattern = preg_replace('/\{([a-zA-Z_]+)\}/', '([^/]+)', $path);
        return '#^' . $pattern . '$#';
    }

    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = $this->getUri();

        if ($method === 'POST' && isset($_POST['_method'])) {
            $method = strtoupper($_POST['_method']);
        }

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }
            if (preg_match($route['pattern'], $uri, $matches)) {
                array_shift($matches);
                $this->runMiddleware($route['middleware']);
                $this->callHandler($route['handler'], $matches);
                return;
            }
        }

        http_response_code(404);
        View::render('errors/404', [], 'main');
    }

    private function getUri(): string
    {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $basePath = dirname($_SERVER['SCRIPT_NAME']);
        if ($basePath !== '/' && str_starts_with($uri, $basePath)) {
            $uri = substr($uri, strlen($basePath));
        }
        return '/' . trim($uri, '/');
    }

    private function runMiddleware(array $middleware): void
    {
        foreach ($middleware as $mw) {
            $class = "App\\Middleware\\{$mw}";
            if (class_exists($class)) {
                (new $class())->handle();
            }
        }
    }

    private function callHandler(array $handler, array $params): void
    {
        [$controller, $method] = $handler;
        $class = "App\\Controllers\\{$controller}";
        if (!class_exists($class)) {
            http_response_code(500);
            echo "Controller not found: {$class}";
            return;
        }
        $instance = new $class();
        if (!method_exists($instance, $method)) {
            http_response_code(500);
            echo "Method not found: {$method}";
            return;
        }
        call_user_func_array([$instance, $method], $params);
    }
}
