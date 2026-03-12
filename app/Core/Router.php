<?php

class Router {
    protected $routes = [];

    // Add a route
    public function add($method, $uri, $controller, $action) {
        $this->routes[] = [
            'method' => strtoupper($method),
            'uri' => trim($uri, '/'),
            'controller' => $controller,
            'action' => $action
        ];
    }

    // Dispatch the request
    public function dispatch($uri, $method) {
        $path = '';

        // 1. Priority: Check if URL matches a RewriteRule param (standard on many hosts)
        if (isset($_GET['url'])) {
            $path = trim($_GET['url'], '/');
        } else {
            // 2. Fallback: Parse REQUEST_URI manually
            $requestUri = parse_url($uri, PHP_URL_PATH);
            
            // Dynamic Base Path Handling:
            $scriptName = $_SERVER['SCRIPT_NAME'];
            $scriptDir = dirname($scriptName);
            $scriptDir = str_replace('\\', '/', $scriptDir); // Normalize Windows paths
            
            // Ensure proper stripping of base path (Case-Insensitive for robustness)
            if ($scriptDir !== '/' && stripos($requestUri, $scriptDir) === 0) {
                $path = substr($requestUri, strlen($scriptDir));
            } else {
                $path = $requestUri;
            }

            // Strip index.php if present in the path (common in some configs)
            if (stripos($path, '/index.php') === 0) {
                $path = substr($path, strlen('/index.php'));
            }
        }

        $path = trim($path, '/');
        $uri = $path ?: ''; // Default to empty string (Home)

        // Debug: Uncomment to trace routing issues on production
        // echo "Route: " . htmlspecialchars($uri) . "<br>";

        foreach ($this->routes as $route) {
            // Case-Insensitive Route Matching? 
            // For now, keep it strict or the user might duplicate content. 
            // But usually 'register' vs 'Register' shouldn't matter for usability.
            // Let's make it case-insensitive for better UX.
            if (strcasecmp($route['uri'], $uri) === 0 && $route['method'] === strtoupper($method)) {
                require_once '../app/Controllers/' . $route['controller'] . '.php';
                $controller = new $route['controller']();
                $action = $route['action'];
                $controller->$action();
                return;
            }
        }

        // 404 Route
        http_response_code(404);
        echo "<h1>404 Not Found</h1>";
        echo "<p>The requested URL was not found on this server.</p>";
        echo "<hr>";
        echo "<h3>Debug Info:</h3>";
        echo "<ul>";
        echo "<li><strong>Method:</strong> " . htmlspecialchars($method) . "</li>";
        echo "<li><strong>Requested URI:</strong> " . htmlspecialchars($uri) . "</li>";
        echo "<li><strong>Parsed Path:</strong> " . htmlspecialchars($path) . "</li>";
        echo "</ul>";
        echo "<p><em>If you are the admin, ensure .htaccess is uploaded and mod_rewrite is enabled.</em></p>";
    }
}
