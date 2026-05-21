<?php
/**
 * actions/delete.php
 * Elimina un usuario de la sesión por su índice.
 */

require_once '../includes/session.php';
require_once '../includes/helpers.php';

$id    = isset($_GET['id']) ? (int) $_GET['id'] : null;
$users = getUsers();

if ($id === null || !isset($users[$id])) {
    setMessage('error', 'Usuario no encontrado.');
    header('Location: ../index.php');
    exit;
}

$nombre   = $users[$id]['nombre'];
$apellido = $users[$id]['apellido'];

deleteUser($id);
setMessage('success', "Usuario «{$nombre} {$apellido}» eliminado correctamente.");
header('Location: ../index.php');
exit;
