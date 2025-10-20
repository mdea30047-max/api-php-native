<?php
class Router {
    private $routes = [];

    public function add($method, $path, $callback) {
        $this->routes[] = [
            'method' => strtoupper($method),
            'path' => $path,
            'callback' => $callback
        ];
    }

    public function dispatch($requestUri, $requestMethod) {
        foreach ($this->routes as $route) {
            $pattern = "@^" . preg_replace('/\{([\w]+)\}/', '([\w-]+)', $route['path']) . "$@";
            if ($requestMethod == $route['method'] && preg_match($pattern, $requestUri, $matches)) {
                array_shift($matches);
                return call_user_func_array($route['callback'], $matches);
            }
        }

        header("Content-Type: application/json");
        http_response_code(404);
        echo json_encode(["success" => false, "message" => "Route not found"]);
    }
}
