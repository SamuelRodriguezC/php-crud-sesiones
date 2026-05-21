<?php
require_once 'includes/session.php';
require_once 'includes/helpers.php';

$users   = getUsers();
$message = getMessage();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <header class="page-header">
            <h1>Gestión de Usuarios</h1>
            <a href="create.php" class="btn btn-primary">+ Nuevo Usuario</a>
        </header>

        <?php if ($message): ?>
            <div class="alert alert-<?= htmlspecialchars($message['type']) ?>">
                <?= htmlspecialchars($message['text']) ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <?php if (empty($users)): ?>
                <div class="empty-state">
                    <p>No hay usuarios registrados todavía.</p>
                    <a href="create.php" class="btn btn-primary">Crear el primero</a>
                </div>
            <?php else: ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nombre</th>
                            <th>Apellido</th>
                            <th>Fecha de Registro</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $id => $user): ?>
                            <tr>
                                <td><?= htmlspecialchars($id + 1) ?></td>
                                <td><?= htmlspecialchars($user['nombre']) ?></td>
                                <td><?= htmlspecialchars($user['apellido']) ?></td>
                                <td><?= htmlspecialchars($user['created_at']) ?></td>
                                <td class="actions">
                                    <a href="edit.php?id=<?= $id ?>" class="btn btn-sm btn-warning">Editar</a>
                                    <button
                                        class="btn btn-sm btn-danger"
                                        onclick="confirmDelete(<?= $id ?>, '<?= htmlspecialchars($user['nombre'] . ' ' . $user['apellido']) ?>')">
                                        Eliminar
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

    <!-- Modal de confirmación -->
    <div id="deleteModal" class="modal-overlay" style="display:none;">
        <div class="modal">
            <h2>Confirmar eliminación</h2>
            <p id="deleteMessage">¿Estás seguro de eliminar este usuario?</p>
            <div class="modal-actions">
                <a id="confirmDeleteBtn" href="#" class="btn btn-danger">Sí, eliminar</a>
                <button onclick="closeModal()" class="btn btn-secondary">Cancelar</button>
            </div>
        </div>
    </div>

    <script>
        function confirmDelete(id, name) {
            document.getElementById('deleteMessage').textContent =
                '¿Estás seguro de que deseas eliminar a ' + name + '?';
            document.getElementById('confirmDeleteBtn').href = 'actions/delete.php?id=' + id;
            document.getElementById('deleteModal').style.display = 'flex';
        }

        function closeModal() {
            document.getElementById('deleteModal').style.display = 'none';
        }

        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });
    </script>
</body>
</html>
