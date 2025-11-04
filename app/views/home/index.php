<?php require_once VIEWS_PATH . '/layouts/header.php'; ?>

<div class="container">
    <div class="hero">
        <h1><?php echo htmlspecialchars($message); ?></h1>
        <p class="lead"><?php echo htmlspecialchars($description); ?></p>

        <div class="features">
            <div class="feature-card">
                <h3>Modelo (Model)</h3>
                <p>Gestiona los datos y la lógica de negocio. Se comunica con la base de datos.</p>
            </div>

            <div class="feature-card">
                <h3>Vista (View)</h3>
                <p>Presenta la información al usuario. Archivos PHP con HTML que muestran los datos.</p>
            </div>

            <div class="feature-card">
                <h3>Controlador (Controller)</h3>
                <p>Intermediario entre Modelo y Vista. Procesa las peticiones del usuario.</p>
            </div>
        </div>

        <div class="info-box">
            <h2>Características del proyecto:</h2>
            <ul>
                <li>Sistema de enrutamiento personalizado</li>
                <li>Autoloader para carga automática de clases</li>
                <li>Clase base Controller con métodos auxiliares</li>
                <li>Clase base Model con operaciones CRUD</li>
                <li>Vistas con layouts reutilizables</li>
                <li>URLs limpias mediante .htaccess</li>
                <li>Configuración centralizada</li>
                <li>Seguridad con prepared statements y sanitización</li>
            </ul>
        </div>

        <div class="actions">
            <a href="<?php echo BASE_URL; ?>/home/about" class="btn btn-primary">Saber más</a>
            <a href="<?php echo BASE_URL; ?>/home/users" class="btn btn-secondary">Ver usuarios</a>
        </div>
    </div>
</div>

<?php require_once VIEWS_PATH . '/layouts/footer.php'; ?>
