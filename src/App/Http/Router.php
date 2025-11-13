<?php

declare(strict_types=1);

namespace App\Http;

final class Router
{
    /** @var array<string, array<string, callable>> */
    private array $routes = [];

    public function get(string $path, callable $handler): void
    {
        $this->addRoute('GET', $path, $handler);
    }

    public function post(string $path, callable $handler): void
    {
        $this->addRoute('POST', $path, $handler);
    }

    public function addRoute(string $method, string $path, callable $handler): void
    {
        $method = strtoupper($method);
        $this->routes[$method][$path] = $handler;
    }

    public function dispatch(string $method, string $path): void
    {
        $method = strtoupper($method);

        if (!isset($this->routes[$method][$path])) {
            Response::text('Not Found', 404)->send();

            return;
        }

        $handler = $this->routes[$method][$path];

        try {
            $response = $handler();
        } catch (\Throwable $exception) {
            Response::json(['error' => $exception->getMessage()], 500)->send();

            return;
        }

        if ($response instanceof Response) {
            $response->send();

            return;
        }

        Response::text('Invalid handler response', 500)->send();
    }
}

