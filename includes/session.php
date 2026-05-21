<?php
/**
 * session.php
 * Inicializa la sesión y provee funciones para manejar
 * usuarios, mensajes y errores almacenados en $_SESSION.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Inicializar el array de usuarios si no existe
if (!isset($_SESSION['users'])) {
    $_SESSION['users'] = [];
}

/**
 * Retorna todos los usuarios almacenados en sesión.
 */
function getUsers(): array
{
    return $_SESSION['users'] ?? [];
}

/**
 * Agrega un nuevo usuario a la sesión.
 */
function createUser(string $nombre, string $apellido): void
{
    $_SESSION['users'][] = [
        'nombre'     => $nombre,
        'apellido'   => $apellido,
        'created_at' => date('Y-m-d H:i:s'),
    ];
}

/**
 * Actualiza un usuario existente por su índice.
 * La fecha de creación nunca se modifica.
 */
function updateUser(int $id, string $nombre, string $apellido): bool
{
    if (!isset($_SESSION['users'][$id])) {
        return false;
    }

    $_SESSION['users'][$id]['nombre']   = $nombre;
    $_SESSION['users'][$id]['apellido'] = $apellido;

    return true;
}

/**
 * Elimina un usuario por su índice y re-indexa el array.
 */
function deleteUser(int $id): bool
{
    if (!isset($_SESSION['users'][$id])) {
        return false;
    }

    array_splice($_SESSION['users'], $id, 1);

    return true;
}
