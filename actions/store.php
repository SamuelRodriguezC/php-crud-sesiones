<?php
/**
 * actions/store.php
 * Recibe el formulario de creación, valida y guarda el usuario.
 */

require_once '../includes/session.php';
require_once '../includes/helpers.php';

// Solo aceptar POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

$nombre   = sanitize($_POST['nombre']   ?? '');
$apellido = sanitize($_POST['apellido'] ?? '');

$errors = validateUserInput($nombre, $apellido);

if (!empty($errors)) {
    setErrors($errors);
    setOldInput(['nombre' => $nombre, 'apellido' => $apellido]);
    header('Location: ../create.php');
    exit;
}

createUser($nombre, $apellido);
setMessage('success', "Usuario «{$nombre} {$apellido}» creado correctamente.");
header('Location: ../index.php');
exit;
