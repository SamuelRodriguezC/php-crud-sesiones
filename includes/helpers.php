<?php
/**
 * helpers.php
 * Funciones utilitarias para mensajes flash, errores
 * y recuperación de input previo (flash data).
 */

/**
 * Guarda un mensaje flash (éxito o error) en sesión.
 */
function setMessage(string $type, string $text): void
{
    $_SESSION['flash_message'] = ['type' => $type, 'text' => $text];
}

/**
 * Recupera y elimina el mensaje flash de la sesión.
 */
function getMessage(): ?array
{
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return $message;
    }
    return null;
}

/**
 * Guarda errores de validación en sesión.
 */
function setErrors(array $errors): void
{
    $_SESSION['errors'] = $errors;
}

/**
 * Recupera y elimina los errores de la sesión.
 */
function getErrors(): array
{
    if (isset($_SESSION['errors'])) {
        $errors = $_SESSION['errors'];
        unset($_SESSION['errors']);
        return $errors;
    }
    return [];
}

/**
 * Guarda el input anterior para repoblar el formulario.
 */
function setOldInput(array $input): void
{
    $_SESSION['old_input'] = $input;
}

/**
 * Recupera y elimina el input anterior de la sesión.
 */
function getOldInput(): array
{
    if (isset($_SESSION['old_input'])) {
        $old = $_SESSION['old_input'];
        unset($_SESSION['old_input']);
        return $old;
    }
    return [];
}

/**
 * Sanitiza un string: elimina espacios extremos.
 */
function sanitize(string $value): string
{
    return trim($value);
}

/**
 * Valida que nombre y apellido no estén vacíos
 * y que solo contengan caracteres válidos.
 * Retorna array de errores (vacío si todo está bien).
 */
function validateUserInput(string $nombre, string $apellido): array
{
    $errors = [];

    if ($nombre === '') {
        $errors['nombre'] = 'El nombre es obligatorio.';
    } elseif (mb_strlen($nombre) > 50) {
        $errors['nombre'] = 'El nombre no puede superar los 50 caracteres.';
    } elseif (!preg_match('/^[\p{L}\s\-\']+$/u', $nombre)) {
        $errors['nombre'] = 'El nombre contiene caracteres no permitidos.';
    }

    if ($apellido === '') {
        $errors['apellido'] = 'El apellido es obligatorio.';
    } elseif (mb_strlen($apellido) > 50) {
        $errors['apellido'] = 'El apellido no puede superar los 50 caracteres.';
    } elseif (!preg_match('/^[\p{L}\s\-\']+$/u', $apellido)) {
        $errors['apellido'] = 'El apellido contiene caracteres no permitidos.';
    }

    return $errors;
}
