<?php
/**
 * Controller - Clase base para todos los controladores
 */
class Controller
{
    /**
     * Cargar una vista
     *
     * @param string $view Nombre de la vista
     * @param array $data Datos a pasar a la vista
     */
    protected function view($view, $data = [])
    {
        // Convertir el array de datos en variables
        extract($data);

        // Verificar si existe la vista
        $viewFile = VIEWS_PATH . '/' . $view . '.php';

        if (file_exists($viewFile)) {
            require_once $viewFile;
        } else {
            die("La vista '$view' no existe.");
        }
    }

    /**
     * Cargar un modelo
     *
     * @param string $model Nombre del modelo
     * @return object Instancia del modelo
     */
    protected function model($model)
    {
        // Verificar si existe el modelo
        $modelFile = APP_PATH . '/models/' . $model . '.php';

        if (file_exists($modelFile)) {
            require_once $modelFile;
            return new $model();
        } else {
            die("El modelo '$model' no existe.");
        }
    }

    /**
     * Redireccionar a otra URL
     *
     * @param string $url URL a redireccionar
     */
    protected function redirect($url)
    {
        header('Location: ' . BASE_URL . '/' . $url);
        exit;
    }

    /**
     * Obtener datos POST de forma segura
     *
     * @param string $key Clave del dato
     * @param mixed $default Valor por defecto
     * @return mixed
     */
    protected function post($key, $default = null)
    {
        return isset($_POST[$key]) ? htmlspecialchars(trim($_POST[$key]), ENT_QUOTES, 'UTF-8') : $default;
    }

    /**
     * Obtener datos GET de forma segura
     *
     * @param string $key Clave del dato
     * @param mixed $default Valor por defecto
     * @return mixed
     */
    protected function get($key, $default = null)
    {
        return isset($_GET[$key]) ? htmlspecialchars(trim($_GET[$key]), ENT_QUOTES, 'UTF-8') : $default;
    }

    /**
     * Verificar si la petición es POST
     *
     * @return bool
     */
    protected function isPost()
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    /**
     * Devolver respuesta JSON
     *
     * @param mixed $data Datos a enviar
     * @param int $statusCode Código de estado HTTP
     */
    protected function json($data, $statusCode = 200)
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}
