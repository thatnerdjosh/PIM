<?php
namespace Core;

class Router
{
    private string $baseUrl;
    private array $routes = [
        'GET'  => [],
        'POST' => [],
    ];

    public function __construct(string $baseUrl = '')
    {
        $this->baseUrl = rtrim($baseUrl, '/');
    }

    public function get(string $path, string $handler): void
    {
        $this->addRoute('GET', $path, $handler);
    }

    public function post(string $path, string $handler): void
    {
        $this->addRoute('POST', $path, $handler);
    }

    private function addRoute(string $method, string $path, string $handler): void
    {
        $this->routes[$method][] = [
            'pattern' => $this->compilePath($path),
            'handler' => $handler,
            'raw'     => $path,
        ];
    }

    private function compilePath(string $path): string
    {
        $regex = preg_replace('#\\{([a-zA-Z_][a-zA-Z0-9_]*)\\}#', '(?P<$1>[^/]+)', $path);
        return '#^' . rtrim($regex, '/') . '/?$#';
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH) ?? '/';
        $path = preg_replace('#^' . preg_quote($this->baseUrl, '#') . '#', '', $path) ?: '/';

        foreach ($this->routes[$method] ?? [] as $route) {
            if (preg_match($route['pattern'], $path, $matches)) {
                [$controllerName, $action] = explode('@', $route['handler']);

                $controllerClass = 'App\\Controllers\\' . $controllerName;
                if (!class_exists($controllerClass)) {
                    http_response_code(500);
                    echo "Controller {$controllerClass} not found.";
                    return;
                }

                $controller = new $controllerClass();
                if (!method_exists($controller, $action)) {
                    http_response_code(500);
                    echo "Action {$action} not found on controller {$controllerClass}.";
                    return;
                }

                $params = array_filter(
                    $matches,
                    fn($key) => !is_int($key),
                    ARRAY_FILTER_USE_KEY
                );

                call_user_func_array([$controller, $action], $params);
                return;
            }
        }

        http_response_code(404);
        echo "404 Not Found";
    }
}
