<?php
/**
 * Router Class
 * Handles URL routing
 */

class Router {
    private $routes = [];
    private $currentRoute = null;

    /**
     * Add GET route
     */
    public function get($path, $callback) {
        $this->routes['GET'][$path] = $callback;
    }

    /**
     * Add POST route
     */
    public function post($path, $callback) {
        $this->routes['POST'][$path] = $callback;
    }

    /**
     * Add PUT route
     */
    public function put($path, $callback) {
        $this->routes['PUT'][$path] = $callback;
    }

    /**
     * Add DELETE route
     */
    public function delete($path, $callback) {
        $this->routes['DELETE'][$path] = $callback;
    }

    /**
     * Dispatch request
     */
    public function dispatch($path, $method = 'GET') {
        // Normalize path
        $path = '/' . trim($path, '/');

        if (isset($this->routes[$method][$path])) {
            $callback = $this->routes[$method][$path];
            return $this->executeCallback($callback);
        }

        // Try to match routes with parameters
        foreach ($this->routes[$method] as $route => $callback) {
            if ($this->match($route, $path, $params)) {
                return $this->executeCallback($callback, $params);
            }
        }

        // Route not found
        http_response_code(404);
        die('404 - Page not found');
    }

    /**
     * Match route with parameters
     */
    private function match($route, $path, &$params = []) {
        $routePattern = preg_replace('/\{([^}]+)\}/', '(?P<$1>[^/]+)', $route);
        $routePattern = '#^' . $routePattern . '$#';

        if (preg_match($routePattern, $path, $matches)) {
            $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
            return true;
        }

        return false;
    }

    /**
     * Execute callback
     */
    private function executeCallback($callback, $params = []) {
        if (is_string($callback)) {
            list($controller, $method) = explode('@', $callback);
            $controllerClass = $controller . 'Controller';
            $controllerPath = __DIR__ . '/../controllers/' . $controllerClass . '.php';

            if (!file_exists($controllerPath)) {
                die("Controller not found: {$controllerPath}");
            }

            require_once $controllerPath;
            $instance = new $controllerClass();
            
            if (!method_exists($instance, $method)) {
                die("Method {$method} not found in {$controllerClass}");
            }

            return call_user_func_array([$instance, $method], $params);
        } elseif (is_callable($callback)) {
            return call_user_func_array($callback, $params);
        }

        die('Invalid callback');
    }

    /**
     * Get all routes
     */
    public function getRoutes() {
        return $this->routes;
    }
}
