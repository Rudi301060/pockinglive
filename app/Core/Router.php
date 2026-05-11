<?php

namespace App\Core;

class Router
{
    private array $routes = [];

    public function get($path, $action)
    {
        $this->routes['GET'][$path] = $action;
    }

    public function post($path, $action)
    {
        $this->routes['POST'][$path] = $action;
    }

    public function run()
    {
        $method = $_SERVER['REQUEST_METHOD'];

        $uri = parse_url(
            $_SERVER['REQUEST_URI'],
            PHP_URL_PATH
        );

        $uri = rtrim($uri, '/');

        if ($uri === '') {
            $uri = '/';
        }

        if (!isset($this->routes[$method][$uri])) {
            http_response_code(404);
            die('404');
        }

        [$controller, $function] =
            explode('@', $this->routes[$method][$uri]);

        $class = 'App\\Controllers\\' . $controller;

        $instance = new $class();

        $instance->$function();
    }
}
