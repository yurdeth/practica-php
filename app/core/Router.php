<?php
/**
 * Router - Maneja el enrutamiento de la aplicación
 */
class Router
{
    private $controller = 'HomeController';
    private $method = 'index';
    private $params = [];

    /**
     * Procesar la URL y ejecutar el controlador correspondiente
     *
     * @param string $url URL solicitada
     */
    public function dispatch($url)
    {
        // Limpiar la URL
        $url = $this->parseUrl($url);

        // Verificar si existe el controlador
        if (isset($url[0]) && !empty($url[0])) {
            $controllerName = ucfirst($url[0]) . 'Controller';
            $controllerFile = APP_PATH . '/controllers/' . $controllerName . '.php';

            if (file_exists($controllerFile)) {
                $this->controller = $controllerName;
                unset($url[0]);
            }
        }

        // Instanciar el controlador
        $controller = new $this->controller();

        // Verificar si existe el método
        if (isset($url[1]) && !empty($url[1])) {
            if (method_exists($controller, $url[1])) {
                $this->method = $url[1];
                unset($url[1]);
            }
        }

        // Obtener los parámetros
        $this->params = $url ? array_values($url) : [];

        // Ejecutar el método del controlador con los parámetros
        call_user_func_array([$controller, $this->method], $this->params);
    }

    /**
     * Parsear y limpiar la URL
     *
     * @param string $url URL a parsear
     * @return array Array con los segmentos de la URL
     */
    private function parseUrl($url)
    {
        if ($url != null) {
            $url = rtrim($url, '/');
            $url = filter_var($url, FILTER_SANITIZE_URL);
            $url = explode('/', $url);
            return $url;
        }
        return [];
    }
}
