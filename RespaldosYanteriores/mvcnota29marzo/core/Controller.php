<?php
/**
 * Controlador base.
 * Todos los controladores de la aplicación extienden de esta clase.
 */
class Controller
{
    /**
     * Renderiza una vista dentro del layout principal.
     *
     * @param string $view   Ruta relativa a /app/Views/, sin extensión. Ej: 'nota/form'
     * @param array  $data   Variables que estarán disponibles en la vista.
     */
    protected function render(string $view, array $data = []): void
    {
        // Exponer variables al scope de la vista
        extract($data, EXTR_SKIP);

        $viewFile = ROOT . '/app/Views/' . $view . '.php';

        if (!file_exists($viewFile)) {
            throw new RuntimeException("Vista no encontrada: {$viewFile}");
        }

        // Capturar el contenido de la vista
        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        // Envolver en el layout
        require ROOT . '/app/Views/layouts/main.php';
    }

    /**
     * Redirige a una URL interna (relativa a public/).
     */
    protected function redirect(string $uri): void
    {
        $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
        header('Location: ' . $base . $uri);
        exit;
    }

    /**
     * Devuelve un valor POST saneado.
     */
    protected function post(string $key, mixed $default = null): mixed
    {
        return isset($_POST[$key]) ? trim($_POST[$key]) : $default;
    }

    /**
     * Devuelve un valor GET saneado.
     */
    protected function get(string $key, mixed $default = null): mixed
    {
        return isset($_GET[$key]) ? trim($_GET[$key]) : $default;
    }
}
