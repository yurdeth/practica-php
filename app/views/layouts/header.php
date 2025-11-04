<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'Mi Aplicación MVC'; ?> - PHP MVC</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/public/css/style.css">
</head>
<body>
    <header class="main-header">
        <nav class="navbar">
            <div class="container">
                <div class="logo">
                    <a href="<?php echo BASE_URL; ?>">PHP MVC</a>
                </div>
                <ul class="nav-menu">
                    <li><a href="<?php echo BASE_URL; ?>/home/index">Inicio</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/home/about">Acerca de</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/home/users">Usuarios</a></li>
                </ul>
            </div>
        </nav>
    </header>
    <main class="main-content">
