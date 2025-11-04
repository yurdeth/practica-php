# Proyecto PHP MVC Puro

Aplicación web completa desarrollada con PHP puro utilizando el patrón de diseño Modelo-Vista-Controlador (MVC).

## Características

- ✅ **PHP Puro**: Sin frameworks, solo PHP nativo
- ✅ **Patrón MVC**: Separación clara de responsabilidades
- ✅ **Enrutamiento**: Sistema de rutas personalizado
- ✅ **Autoloader**: Carga automática de clases
- ✅ **URLs Limpias**: Mediante `.htaccess`
- ✅ **Base de Datos**: Soporte PDO con prepared statements
- ✅ **Seguridad**: Sanitización de datos y protección XSS/SQL injection
- ✅ **Diseño Responsivo**: Compatible con dispositivos móviles

## Estructura del Proyecto

```
practica-php/
├── app/
│   ├── controllers/          # Controladores de la aplicación
│   │   └── HomeController.php
│   ├── models/               # Modelos (lógica de datos)
│   │   └── User.php
│   ├── views/                # Vistas (interfaz de usuario)
│   │   ├── layouts/
│   │   │   ├── header.php
│   │   │   └── footer.php
│   │   ├── home/
│   │   │   ├── index.php
│   │   │   ├── about.php
│   │   │   └── users.php
│   │   └── partials/
│   └── core/                 # Núcleo del framework
│       ├── Autoloader.php    # Carga automática de clases
│       ├── Router.php        # Sistema de enrutamiento
│       ├── Controller.php    # Controlador base
│       └── Model.php         # Modelo base
├── config/                   # Archivos de configuración
│   └── config.php
├── public/                   # Archivos públicos
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   └── main.js
│   └── images/
├── logs/                     # Archivos de log
├── .htaccess                 # Configuración Apache
└── index.php                 # Punto de entrada de la aplicación
```

## Instalación

### Requisitos

- PHP 7.4 o superior
- Apache con mod_rewrite habilitado
- MySQL (opcional, para usar base de datos)

### Pasos

1. **Descargar el proyecto** en tu directorio web:
   ```bash
   cd /ruta/a/tu/servidor/web
   ```

2. **Configurar Apache**:
   - Asegúrate de que `mod_rewrite` esté habilitado
   - En Linux: `sudo a2enmod rewrite`

3. **Configurar la aplicación**:
   - Edita `config/config.php` y ajusta:
     - `BASE_URL`: La URL base de tu aplicación
     - Credenciales de base de datos (si las usarás)

4. **Configurar permisos** (Linux/Mac):
   ```bash
   chmod 755 -R ruta-proyecto/
   chmod 777 ruta-proyecto/logs/
   ```

5. **Acceder a la aplicación**:
   - Abre tu navegador y visita: `http://localhost/ruta-proyecto`

## Configuración

### Base URL

Edita el archivo `config/config.php`:

```php
// Para localhost
define('BASE_URL', 'http://localhost/ruta-proyecto');

// Para servidor en producción
define('BASE_URL', 'https://tudominio.com');
```

### Base de Datos

Si deseas usar base de datos, configura las credenciales en `config/config.php`:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'nombre_base_datos');
define('DB_USER', 'usuario');
define('DB_PASS', 'contraseña');
```

Luego, crea la tabla de ejemplo:

```sql
CREATE DATABASE mvc_database;
USE mvc_database;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (name, email) VALUES
('Juan Pérez', 'juan@example.com'),
('María García', 'maria@example.com'),
('Carlos López', 'carlos@example.com');
```

## Uso

### Crear un nuevo Controlador

1. Crea un archivo en `app/controllers/`:

```php
<?php
class ProductController extends Controller
{
    public function index()
    {
        $data = ['title' => 'Productos'];
        $this->view('product/index', $data);
    }
}
```

2. Accede mediante: `http://localhost/practica-php/product/index`

### Crear un nuevo Modelo

1. Crea un archivo en `app/models/`:

```php
<?php
class Product extends Model
{
    protected $table = 'products';

    public function getActiveProducts()
    {
        return $this->query("SELECT * FROM {$this->table} WHERE active = 1");
    }
}
```

### Crear una nueva Vista

1. Crea un archivo en `app/views/`:

```php
<?php require_once VIEWS_PATH . '/layouts/header.php'; ?>

<div class="container">
    <h1><?php echo $title; ?></h1>
    <!-- Tu contenido aquí -->
</div>

<?php require_once VIEWS_PATH . '/layouts/footer.php'; ?>
```

## Rutas

El sistema de rutas sigue el patrón:

```
http://tudominio.com/controlador/metodo/parametro1/parametro2
```

Ejemplos:
- `/home/index` → HomeController::index()
- `/home/about` → HomeController::about()
- `/user/profile/123` → UserController::profile(123)

## Seguridad

- **Prepared Statements**: Protección contra SQL Injection
- **Sanitización**: Funciones `post()` y `get()` del controlador
- **Headers de seguridad**: Configurados en `.htaccess`
- **Validación de datos**: Siempre en servidor y cliente

## Personalización

### Cambiar tema de colores

Edita las variables CSS en `public/css/style.css`:

```css
:root {
    --primary-color: #3498db;
    --secondary-color: #2ecc71;
    --dark-color: #2c3e50;
    /* ... */
}
```

## Despliegue en Producción

1. Cambia el entorno en `config/config.php`:
   ```php
   define('ENVIRONMENT', 'production');
   ```

2. Desactiva errores visibles (ya configurado automáticamente)

3. Configura HTTPS y actualiza `BASE_URL`

4. Protege el directorio `config/` y `logs/`

## Soporte

Para reportar problemas o sugerencias, abre un issue en el repositorio del proyecto.

## Licencia

Este proyecto es de código abierto y está disponible bajo la licencia MIT.

## Autor

Desarrollado como ejemplo de implementación del patrón MVC en PHP puro.
