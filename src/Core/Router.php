<?php

declare(strict_types=1);

namespace App\Core;

final class Router
{
    /** @var list<array{method:string, pattern:string, handler:callable}> */
    private array $routes = [];

    public function get(string $path, callable $handler): void
    {
        $this->add('GET', $path, $handler);
    }

    public function post(string $path, callable $handler): void
    {
        $this->add('POST', $path, $handler);
    }

    public function patch(string $path, callable $handler): void
    {
        $this->add('PATCH', $path, $handler);
    }

    public function delete(string $path, callable $handler): void
    {
        $this->add('DELETE', $path, $handler);
    }

    private function add(string $method, string $path, callable $handler): void
    {
        $quoted = preg_quote('/' . trim($path, '/'), '#');
        $pattern = preg_replace(
            '/\\\\\{([a-zA-Z_][a-zA-Z0-9_]*)\\\\\}/',
            '(?P<$1>[0-9]+)',
            $quoted
        );

        $this->routes[] = [
            'method' => $method,
            'pattern' => '#^' . $pattern . '/?$#D',
            'handler' => $handler,
        ];
    }

    public function dispatch(string $method, string $path): void
    {
        $allowed = [];

        foreach ($this->routes as $route) {
            if (!preg_match($route['pattern'], $path, $matches)) {
                continue;
            }

            $allowed[] = $route['method'];

            if ($route['method'] !== strtoupper($method)) {
                continue;
            }

            $parameters = [];

            foreach ($matches as $key => $value) {
                if (is_string($key)) {
                    $parameters[$key] = (int) $value;
                }
            }

            ($route['handler'])($parameters);
            return;
        }

        if ($allowed !== []) {
            header('Allow: ' . implode(', ', array_unique($allowed)));
            ApiResponse::error('method_not_allowed', 'HTTP method is not allowed.', 405);
        }

        ApiResponse::error('not_found', 'Route not found.', 404);
    }
}
