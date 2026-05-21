<?php
/**
 * actions/update.php
 * Recibe el formulario de edición, valida y actualiza el usuario.
 */

require_once '../includes/session.php';
require_once '../includes/helpers.php';

// Solo aceptar POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

$id       = isset($_POST['id']) ? (int) $_POST['id'] : null;
$nombre   = sanitize($_POST['nombre']   ?? '');
$apellido = sanitize($_POST['apellido'] ?? '');

// Verificar que el usuario existe
$users = getUsers();
if ($id === null || !isset($users[$id])) {
    setMessage('error', 'Usuario no encontrado.');
    header('Location: ../index.php');
    exit;
}

$errors = validateUserInput($nombre, $apellido);

if (!empty($errors)) {
    setErrors($errors);
    setOldInput(['nombre' => $nombre, 'apellido' => $apellido]);
    header("Location: ../edit.php?id={$id}");
    exit;
}

updateUser($id, $nombre, $apellido);
setMessage('success', "Usuario «{$nombre} {$apellido}» actualizado correctamente.");
header('Location: ../index.php');
exit;
