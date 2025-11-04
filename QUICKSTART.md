# Guía de Inicio Rápido

## Pasos para ejecutar el proyecto

### 1. Verificar requisitos
- PHP 7.4 o superior instalado
- Apache con mod_rewrite habilitado
- Servidor web funcionando

### 2. Configurar BASE_URL
Edita el archivo `config/config.php` y ajusta la línea:

```php
define('BASE_URL', 'http://localhost/ruta-proyecto');
```

Si tu proyecto está en una ruta diferente, cámbiala según corresponda.

### 3. Configurar .htaccess
Edita `.htaccess` y ajusta la línea:

```apache
RewriteBase /ruta-proyecto/
```

Si tu proyecto está en una ruta diferente, cámbiala según corresponda.

### 4. Acceder a la aplicación
Abre tu navegador y visita:

```
http://localhost/ruta-proyecto
```

## URLs disponibles

- **Inicio**: `http://localhost/ruta-proyecto/` o `http://localhost/ruta-proyecto/home/index`
- **Acerca de**: `http://localhost/ruta-proyecto/home/about`
- **Usuarios**: `http://localhost/ruta-proyecto/home/users`

## Estructura de URLs

El patrón de URLs es:
```
http://localhost/ruta-proyecto/{controlador}/{método}/{parámetros}
```

Ejemplos:
- `/home/index` → HomeController → método index()
- `/home/about` → HomeController → método about()
- `/user/profile/123` → UserController → método profile($id)

## Crear tu primer controlador

1. Crea `app/controllers/MiControlador.php`:

```php
<?php
class MiControlador extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'Mi Página',
            'mensaje' => 'Hola Mundo'
        ];
        $this->view('mi/index', $data);
    }
}
```

2. Crea la vista `app/views/mi/index.php`:

```php
<?php require_once VIEWS_PATH . '/layouts/header.php'; ?>

<div class="container">
    <h1><?php echo $mensaje; ?></h1>
</div>

<?php require_once VIEWS_PATH . '/layouts/footer.php'; ?>
```

3. Accede a: `http://localhost/ruta-proyecto/mi/index`

## Base de Datos (Opcional)

Si quieres usar base de datos:

1. Crea una base de datos en MySQL
2. Configura las credenciales en `config/config.php`
3. Usa el modelo base para hacer consultas

Ejemplo en un modelo:

```php
<?php
class Producto extends Model
{
    protected $table = 'productos';

    public function obtenerTodos()
    {
        return $this->getAll();
    }
}
```

## Solución de problemas

### Error 404 en todas las páginas
- Verifica que mod_rewrite esté habilitado
- Revisa que `.htaccess` esté en la raíz del proyecto
- Verifica que `RewriteBase` coincida con tu ruta

### Estilos CSS no se cargan
- Verifica que `BASE_URL` en `config/config.php` sea correcta
- Revisa que los archivos CSS estén en `public/css/`

### Error "Class not found"
- Verifica que el autoloader esté funcionando
- Asegúrate de que los nombres de clases coincidan con los nombres de archivos
- Los controladores deben terminar en "Controller" (ej: HomeController)

## Próximos pasos

1. Explora los archivos en `app/controllers/HomeController.php`
2. Revisa las vistas en `app/views/home/`
3. Estudia el sistema de enrutamiento en `app/core/Router.php`
4. Crea tus propios controladores y modelos
5. Personaliza los estilos en `public/css/style.css`

¡Feliz desarrollo!
