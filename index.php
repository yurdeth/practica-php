<?php
/**
 * Punto de entrada principal de la aplicación
 */

// Configurar sesión ANTES de iniciarla
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0);

// Iniciar sesión
session_start();

// Definir constantes del proyecto
define('ROOT_PATH', __DIR__);
define('APP_PATH', ROOT_PATH . '/app');
define('CONFIG_PATH', ROOT_PATH . '/config');
define('PUBLIC_PATH', ROOT_PATH . '/public');
define('VIEWS_PATH', APP_PATH . '/views');

// Cargar el autoloader
require_once APP_PATH . '/core/Autoloader.php';

// Cargar la configuración
require_once CONFIG_PATH . '/config.php';

// Inicializar el autoloader
Autoloader::register();

// Inicializar el Router
$router = new Router();

// Obtener la URL desde REQUEST_URI o desde $_GET['url']
if (isset($_GET['url'])) {
    $url = $_GET['url'];
} else {
    // Obtener desde REQUEST_URI
    $url = $_SERVER['REQUEST_URI'];

    // Remover query string si existe
    if (($pos = strpos($url, '?')) !== false) {
        $url = substr($url, 0, $pos);
    }

    // Remover el slash inicial
    $url = ltrim($url, '/');
}

// Si está vacía, usar home/index por defecto
if (empty($url)) {
    $url = 'home/index';
}

// Despachar la petición
$router->dispatch($url);