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
        $path = parse_url($uri, PHP_URL_PATH);

        // Dynamic Base Path Handling:
        // Get directory of index.php (e.g. /SECON/public) and strip it from URI
        $scriptDir = dirname($_SERVER['SCRIPT_NAME']);
        $scriptDir = str_replace('\\', '/', $scriptDir); // Normalize Windows paths

        // If URI starts with the script directory, strip it
        if ($scriptDir !== '/' && strpos($path, $scriptDir) === 0) {
            $path = substr($path, strlen($scriptDir));
        }

        $path = trim($path, '/');
        $uri = $path; // Use cleaned path as URI for matching

        foreach ($this->routes as $route) {
            if ($route['uri'] === $uri && $route['method'] === strtoupper($method)) {
                require_once '../app/Controllers/' . $route['controller'] . '.php';
                $controller = new $route['controller']();
                $action = $route['action'];
                $controller->$action();
                return;
            }
        }

        // 404 Route
        echo "<h1>404 Not Found</h1>";
        echo "<p>The requested URL was not found on this server.</p>";
        echo "<hr>";
        echo "<h3>Debug Info:</h3>";
        echo "<ul>";
        echo "<li><strong>Original URI:</strong> " . htmlspecialchars($_SERVER['REQUEST_URI']) . "</li>";
        echo "<li><strong>Parsed Path:</strong> " . htmlspecialchars($path) . "</li>";
        echo "<li><strong>Script Dir:</strong> " . htmlspecialchars($scriptDir) . "</li>";
        echo "<li><strong>Cleaned URI for Routing:</strong> " . htmlspecialchars($path) . "</li>"; // $uri was overwritten by $path logic above
        echo "</ul>";
        echo "<p>Please copy this debug info and share it with support.</p>";
    }
}
