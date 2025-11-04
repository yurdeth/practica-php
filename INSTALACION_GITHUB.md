# Instalación desde GitHub

Esta guía te ayudará a clonar y configurar el proyecto desde GitHub.

## Requisitos Previos

- PHP 7.4 o superior
- Servidor web (Apache o Nginx)
- MySQL (opcional, para usar base de datos)
- Git instalado

## Pasos de Instalación

### 1. Descomprimir y/o abrir el proyecto

### 2. Configurar el archivo de configuración

```bash
# Copiar el archivo de ejemplo
cp config/config.example.php config/config.php

# Editar con tu editor favorito
nano config/config.php
# o
vim config/config.php
# o
code config/config.php
```

**Ajusta estos valores en `config/config.php`:**

```php
// URL base (ajusta según tu entorno)
define('BASE_URL', 'http://localhost/tu-url');

// Credenciales de base de datos
define('DB_HOST', 'localhost');
define('DB_NAME', 'tu_base_datos');
define('DB_USER', 'tu_usuario');
define('DB_PASS', 'tu_contraseña');

// Zona horaria
date_default_timezone_set('America/Tu_Zona');
```

### 3. Configurar permisos

```bash
# En Linux/Mac
chmod -R 755 .
chmod -R 777 logs/
```

### 4. Configurar servidor web

#### Opción A: Apache

**Con .htaccess (ya incluido):**

El archivo `.htaccess` ya está configurado. Solo asegúrate de:

1. Habilitar `mod_rewrite`:
   ```bash
   sudo a2enmod rewrite
   sudo systemctl restart apache2
   ```

2. Permitir `.htaccess` en la configuración de Apache:
   ```apache
   <Directory /ruta/al/proyecto>
       AllowOverride All
   </Directory>
   ```

#### Opción B: Nginx

**Crear configuración del sitio:**

```bash
sudo nano /etc/nginx/sites-available/proyecto
```

**Pegar esta configuración:**

```nginx
server {
    listen 80;
    server_name localhost;  # o tu dominio

    root /ruta/completa/al/proyecto/;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        try_files $uri =404;
        fastcgi_pass unix:/run/php/php8.2-fpm.sock;  # Ajusta tu versión
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

**Habilitar el sitio:**

```bash
sudo ln -s /etc/nginx/sites-available/proyecto /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

### 5. Crear base de datos (opcional)

Si vas a usar base de datos:

```bash
mysql -u root -p
```

```sql
CREATE DATABASE nombre_base_datos CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Crear tabla de ejemplo
USE nombre_base_datos;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insertar datos de ejemplo
INSERT INTO users (name, email) VALUES
('Juan Pérez', 'juan@example.com'),
('María García', 'maria@example.com'),
('Carlos López', 'carlos@example.com');
```

### 6. Probar la instalación

Abre tu navegador y visita:

- **Apache:** `http://localhost/tu-url`
- **Nginx:** `http://localhost` (o tu dominio configurado)

Deberías ver la página de inicio del proyecto.

### 7. Verificar que las rutas funcionan

Prueba estas URLs:

- `http://tu-url/` → Página de inicio
- `http://tu-url/home/about` → Página "Acerca de"
- `http://tu-url/home/users` → Lista de usuarios

Si todas muestran contenido diferente, ¡está funcionando correctamente! ✅

## Solución de Problemas

### Error: "config.php not found"

```bash
# Asegúrate de haber copiado el archivo de ejemplo
cp config/config.example.php config/config.php
```

### Error: "Permission denied" en logs/

```bash
chmod 777 logs/
```

### Las rutas no funcionan (siempre muestra la misma página)

**En Apache:**
- Verifica que `mod_rewrite` esté habilitado
- Verifica que `AllowOverride All` esté configurado

**En Nginx:**
- Verifica que la configuración tenga `try_files $uri $uri/ /index.php?$query_string;`
- Recarga Nginx: `sudo systemctl reload nginx`

### CSS/JS no cargan

Verifica que `BASE_URL` en `config/config.php` sea correcta.

## Archivos Importantes

- `config/config.php` → **NO SE SUBE** (está en .gitignore)
- `config/config.example.php` → Plantilla de configuración
- `.gitignore` → Archivos ignorados por Git
- `README.md` → Documentación principal

## Próximos Pasos

1. Lee el `README.md` para documentación completa
2. Lee `QUICKSTART.md` para empezar a desarrollar
3. Comienza a crear tus propios controladores y modelos

¡Feliz desarrollo! 🚀
