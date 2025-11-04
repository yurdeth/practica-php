<?php
/**
 * Autoloader - Carga automáticamente las clases del proyecto
 */
class Autoloader
{
    /**
     * Registrar el autoloader
     */
    public static function register()
    {
        spl_autoload_register([__CLASS__, 'load']);
    }

    /**
     * Cargar una clase automáticamente
     *
     * @param string $className Nombre de la clase a cargar
     */
    private static function load($className)
    {
        // Buscar en core
        $coreFile = APP_PATH . '/core/' . $className . '.php';
        if (file_exists($coreFile)) {
            require_once $coreFile;
            return;
        }

        // Buscar en controllers (ej: HomeController)
        if (strpos($className, 'Controller') !== false) {
            $controllerFile = APP_PATH . '/controllers/' . $className . '.php';
            if (file_exists($controllerFile)) {
                require_once $controllerFile;
                return;
            }
        }

        // Buscar en models
        $modelFile = APP_PATH . '/models/' . $className . '.php';
        if (file_exists($modelFile)) {
            require_once $modelFile;
            return;
        }
    }
}
