<?php require_once VIEWS_PATH . '/layouts/header.php'; ?>

<div class="container">
    <div class="content-section">
        <h1><?php echo htmlspecialchars($title); ?></h1>
        <p class="lead">Ejemplo de cómo cargar datos desde un modelo</p>

        <div class="users-table">
            <h2>Lista de Usuarios</h2>
            <p><em>Datos de ejemplo del modelo User</em></p>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Fecha de creación</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($users)): ?>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($user['id']); ?></td>
                                <td><?php echo htmlspecialchars($user['name']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td><?php echo htmlspecialchars($user['created_at']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4">No hay usuarios disponibles</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="info-box">
            <h3>Nota:</h3>
            <p>
                Estos son datos de ejemplo. Para usar una base de datos real,
                configura las credenciales en <code>config/config.php</code> y
                descomenta el código en el modelo User.
            </p>
        </div>

        <div class="back-link">
            <a href="<?php echo BASE_URL; ?>" class="btn btn-primary">Volver al inicio</a>
        </div>
    </div>
</div>

<?php require_once VIEWS_PATH . '/layouts/footer.php'; ?>
