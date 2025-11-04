<?php
/**
 * Archivo de configuración de EJEMPLO
 *
 * INSTRUCCIONES:
 * 1. Copia este archivo como config.php
 * 2. Ajusta los valores según tu entorno
 * 3. NUNCA subas config.php a GitHub (está en .gitignore)
 */

// Configuración de la aplicación
define('APP_NAME', 'Mi Aplicación MVC');
define('APP_VERSION', '1.0.0');

// URL base de la aplicación
// Ajusta esto según tu entorno (localhost, dominio, etc.)
define('BASE_URL', 'http://localhost/practica-php');  // Apache
// define('BASE_URL', 'http://practica-php.test');     // Nginx con virtual host

// Configuración de base de datos
define('DB_HOST', 'localhost');
define('DB_NAME', 'nombre_de_tu_base_de_datos');
define('DB_USER', 'tu_usuario');
define('DB_PASS', 'tu_contraseña');

// Configuración de entorno
define('ENVIRONMENT', 'development'); // development, production

// Configuración de errores
if (ENVIRONMENT === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
    ini_set('error_log', ROOT_PATH . '/logs/error.log');
}

// Zona horaria
// Ajusta según tu ubicación: https://www.php.net/manual/es/timezones.php
date_default_timezone_set('America/Mexico_City');

// Charset por defecto
ini_set('default_charset', 'UTF-8');
