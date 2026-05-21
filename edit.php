<?php
require_once 'includes/session.php';
require_once 'includes/helpers.php';

$id     = isset($_GET['id']) ? (int) $_GET['id'] : null;
$users  = getUsers();
$errors = getErrors();

// Verificar que el usuario existe
if ($id === null || !isset($users[$id])) {
    setMessage('error', 'Usuario no encontrado.');
    header('Location: index.php');
    exit;
}

// Si hay input antiguo (tras error), usarlo; si no, los datos actuales del usuario
$old  = getOldInput();
$user = !empty($old) ? $old : $users[$id];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuario</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container container-sm">
        <header class="page-header">
            <h1>Editar Usuario</h1>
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
            <form method="POST" action="actions/update.php">
                <input type="hidden" name="id" value="<?= $id ?>">

                <div class="form-group">
                    <label for="nombre">Nombre</label>
                    <input
                        type="text"
                        id="nombre"
                        name="nombre"
                        class="form-control <?= isset($errors['nombre']) ? 'is-invalid' : '' ?>"
                        value="<?= htmlspecialchars($user['nombre']) ?>"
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
                        value="<?= htmlspecialchars($user['apellido']) ?>"
                        placeholder="Ingresa el apellido"
                        maxlength="50"
                    >
                </div>

                <div class="form-group">
                    <label>Fecha de Registro</label>
                    <input
                        type="text"
                        class="form-control"
                        value="<?= htmlspecialchars($users[$id]['created_at']) ?>"
                        disabled
                    >
                    <small class="form-hint">La fecha de registro no puede modificarse.</small>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Actualizar Usuario</button>
                    <a href="index.php" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
