<?php
declare(strict_types=1);

namespace App;

final class Router
{
    /** @var array<int, array{method: string, regex: string, handler: callable|array, params: array<int, string>}> */
    private array $routes = [];

    public function get(string $path, callable|array $handler): void
    {
        $this->add('GET', $path, $handler);
    }

    public function post(string $path, callable|array $handler): void
    {
        $this->add('POST', $path, $handler);
    }

    private function add(string $method, string $path, callable|array $handler): void
    {
        $params = [];
        $regex = preg_replace_callback('/\{([a-z_]+)\}/', static function (array $m) use (&$params): string {
            $params[] = $m[1];

            return '(?P<' . $m[1] . '>[^/]+)';
        }, $path);

        $this->routes[] = [
            'method' => $method,
            'regex' => '#^' . $regex . '$#',
            'handler' => $handler,
            'params' => $params,
        ];
    }

    public function dispatch(string $method, string $path): void
    {
        $method = strtoupper($method);
        if ($method === 'HEAD') {
            $method = 'GET';
        }

        $normalized = '/' . trim($path, '/');
        $pathMatched = false;

        foreach ($this->routes as $route) {
            if (!preg_match($route['regex'], $normalized, $matches)) {
                continue;
            }
            if ($route['method'] !== $method) {
                $pathMatched = true;
                continue;
            }

            $args = [];
            foreach ($route['params'] as $param) {
                $args[] = rawurldecode((string) $matches[$param]);
            }

            $handler = $route['handler'];
            if (is_array($handler)) {
                [$class, $action] = $handler;
                $handler = [new $class(), $action];
            }
            $handler(...$args);

            return;
        }

        abort_http($pathMatched ? 405 : 404);
    }
}
