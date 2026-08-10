<?php
/**
 * Router Class - Handles dynamic URL routing
 */

class Router {
    private $routes = [];
    private $basePath = '/tribetruck/public';
    
    /**
     * Add a route
     * @param string $method HTTP method
     * @param string $path URL path
     * @param array $handler [controller, method]
     */
    public function addRoute($method, $path, $handler) {
        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'handler' => $handler,
            'pattern' => $this->convertToRegex($path)
        ];
    }
    
    /**
     * Convert route path to regex pattern
     * @param string $path
     * @return string
     */
    private function convertToRegex($path) {
        // Convert {param} to named capture groups
        $pattern = preg_replace('/\{([a-zA-Z_]+)\}/', '(?P<$1>[^/]+)', $path);
        return '#^' . $pattern . '$#';
    }
    
    /**
     * Dispatch the request to appropriate controller
     */
    public function dispatch() {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        
        // Remove base path
        if (!empty($this->basePath) && strpos($uri, $this->basePath) === 0) {
            $uri = substr($uri, strlen($this->basePath));
        }
        
        // Remove trailing slash
        $uri = rtrim($uri, '/') ?: '/';
        
        $method = $_SERVER['REQUEST_METHOD'];
        
        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }
            
            if (preg_match($route['pattern'], $uri, $matches)) {
                // Extract named parameters
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                
                // Call controller method
                list($controller, $action) = $route['handler'];
                
                if (class_exists($controller)) {
                    $instance = new $controller();
                    call_user_func_array([$instance, $action], $params);
                    return;
                }
            }
        }
        
        // Default routes if none matched
        $this->handleDefaultRoutes($uri, $method);
    }
    
    /**
     * Handle default routing convention
     * @param string $uri
     * @param string $method
     */
    private function handleDefaultRoutes($uri, $method) {
        $parts = array_filter(explode('/', $uri), 'strlen');
        
        if (empty($parts)) {
            // Default to home
            $controller = 'HomeController';
            $action = 'index';
            $params = [];
        } else {
            $controllerName = ucfirst(array_shift($parts));
            $action = !empty($parts) ? array_shift($parts) : 'index';
            
            // Determine namespace based on first part
            $namespace = '';
            if (in_array(strtolower($controllerName), ['admin', 'store', 'customer', 'api'])) {
                $namespace = ucfirst(strtolower($controllerName)) . '\\';
                $controllerName = !empty($parts) ? ucfirst(array_shift($parts)) : 'Home';
                $action = !empty($parts) ? array_shift($parts) : 'index';
            }
            
            $controller = $namespace . $controllerName . 'Controller';
            $params = $parts;
        }
        
        if (class_exists($controller)) {
            $instance = new $controller();
            if (method_exists($instance, $action)) {
                call_user_func_array([$instance, $action], $params);
                return;
            }
        }
        
        // 404 Not Found
        http_response_code(404);
        require_once APP_PATH . '/views/errors/404.php';
    }
    
    /**
     * GET route
     */
    public function get($path, $handler) {
        $this->addRoute('GET', $path, $handler);
    }
    
    /**
     * POST route
     */
    public function post($path, $handler) {
        $this->addRoute('POST', $path, $handler);
    }
    
    /**
     * PUT route
     */
    public function put($path, $handler) {
        $this->addRoute('PUT', $path, $handler);
    }
    
    /**
     * DELETE route
     */
    public function delete($path, $handler) {
        $this->addRoute('DELETE', $path, $handler);
    }
}
