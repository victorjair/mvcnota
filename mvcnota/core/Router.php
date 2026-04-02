<?php
/**
 * Router simple — registra rutas GET/POST y las despacha al controlador correcto.
 */
class Router
{
    private array $routes = [];

    /** Registra una ruta GET */
    public function get(string $uri, string $action): void
    {
        $this->routes['GET'][$uri] = $action;
    }

    /** Registra una ruta POST */
    public function post(string $uri, string $action): void
    {
        $this->routes['POST'][$uri] = $action;
    }

    /** Despacha la petición actual al controlador/método correspondiente */
    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri    = $this->parseUri();

        if (!isset($this->routes[$method][$uri])) {
            http_response_code(404);
            echo '<h1>404 – Página no encontrada</h1>';
            return;
        }

        [$controllerName, $action] = explode('@', $this->routes[$method][$uri]);

        $controllerFile = ROOT . '/app/Controllers/' . $controllerName . '.php';

        if (!file_exists($controllerFile)) {
            throw new RuntimeException("Controlador no encontrado: {$controllerName}");
        }

        require_once $controllerFile;

        $controller = new $controllerName();
        $controller->$action();
    }

    /** Extrae el URI limpio (sin query string ni base path) */
    private function parseUri(): string
    {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // Si la app no está en la raíz del servidor, eliminar el subfolder
        $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
        if ($base !== '' && str_starts_with($uri, $base)) {
            $uri = substr($uri, strlen($base));
        }

        return '/' . ltrim($uri, '/');
    }
}
