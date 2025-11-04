<?php require_once VIEWS_PATH . '/layouts/header.php'; ?>

<div class="container">
    <div class="content-section">
        <h1><?php echo htmlspecialchars($message); ?></h1>
        <p class="lead"><?php echo htmlspecialchars($description); ?></p>

        <div class="about-content">
            <h2>¿Qué es MVC?</h2>
            <p>
                MVC (Modelo-Vista-Controlador) es un patrón de arquitectura de software que separa la aplicación en tres componentes principales:
            </p>

            <div class="mvc-explanation">
                <div class="mvc-item">
                    <h3>Modelo (Model)</h3>
                    <p>
                        Representa la capa de datos y la lógica de negocio. Se encarga de acceder a la base de datos,
                        procesar la información y aplicar las reglas de negocio.
                    </p>
                    <p><strong>Ubicación:</strong> <code>app/models/</code></p>
                </div>

                <div class="mvc-item">
                    <h3>Vista (View)</h3>
                    <p>
                        Es la capa de presentación. Muestra la información al usuario de forma visual.
                        Contiene el HTML, CSS y JavaScript necesarios para la interfaz.
                    </p>
                    <p><strong>Ubicación:</strong> <code>app/views/</code></p>
                </div>

                <div class="mvc-item">
                    <h3>Controlador (Controller)</h3>
                    <p>
                        Actúa como intermediario entre el Modelo y la Vista. Recibe las peticiones del usuario,
                        procesa la lógica necesaria y decide qué vista mostrar.
                    </p>
                    <p><strong>Ubicación:</strong> <code>app/controllers/</code></p>
                </div>
            </div>

            <h2>Estructura del proyecto</h2>
            <pre><code>proyecto/
├── app/
│   ├── controllers/     # Controladores
│   ├── models/          # Modelos
│   ├── views/           # Vistas
│   │   ├── layouts/     # Plantillas reutilizables
│   │   ├── home/        # Vistas de Home
│   │   └── partials/    # Componentes parciales
│   └── core/            # Núcleo del framework
│       ├── Autoloader.php
│       ├── Router.php
│       ├── Controller.php
│       └── Model.php
├── config/              # Archivos de configuración
├── public/              # Archivos públicos
│   ├── css/
│   ├── js/
│   └── images/
├── logs/                # Logs de la aplicación
└── index.php            # Punto de entrada</code></pre>

            <div class="back-link">
                <a href="<?php echo BASE_URL; ?>" class="btn btn-primary">Volver al inicio</a>
            </div>
        </div>
    </div>
</div>

<?php require_once VIEWS_PATH . '/layouts/footer.php'; ?>
