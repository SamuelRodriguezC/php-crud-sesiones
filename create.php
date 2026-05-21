<?php
require_once 'includes/session.php';
require_once 'includes/helpers.php';

$errors = getErrors();
$old    = getOldInput();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Usuario</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container container-sm">
        <header class="page-header">
            <h1>Crear Usuario</h1>
            <a href="index.php" class="btn btn-secondary">← Volver</a>
        </header>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="card">
            <form method="POST" action="actions/store.php">
                <div class="form-group">
                    <label for="nombre">Nombre</label>
                    <input
                        type="text"
                        id="nombre"
                        name="nombre"
                        class="form-control <?= isset($errors['nombre']) ? 'is-invalid' : '' ?>"
                        value="<?= htmlspecialchars($old['nombre'] ?? '') ?>"
                        placeholder="Ingresa el nombre"
                        maxlength="50"
                    >
                </div>

                <div class="form-group">
                    <label for="apellido">Apellido</label>
                    <input
                        type="text"
                        id="apellido"
                        name="apellido"
                        class="form-control <?= isset($errors['apellido']) ? 'is-invalid' : '' ?>"
                        value="<?= htmlspecialchars($old['apellido'] ?? '') ?>"
                        placeholder="Ingresa el apellido"
                        maxlength="50"
                    >
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Guardar Usuario</button>
                    <a href="index.php" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
