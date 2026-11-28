<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form.php');
    exit;
}

# Lee las contraseñas tal cual (sin trim: un espacio también cuenta); si no es texto, queda vacía
$newPassword     = filter_input(INPUT_POST, 'new_password');
$confirmPassword = filter_input(INPUT_POST, 'confirm_password');
$newPassword     = is_string($newPassword) ? $newPassword : '';
$confirmPassword = is_string($confirmPassword) ? $confirmPassword : '';

# Validar...
$errores   = [];   # errores generales
$faltantes = [];   # reglas que la contraseña no cumple
$new_password_is_empty = empty($newPassword);
if ($new_password_is_empty) {
    $errores[] = 'La nueva contraseña es obligatoria';
}

# minúscula, mayúscula, número, caracter especial, sin espacios, de 8 a 24 caracteres
# "D": un salto de línea al final no se cuela; "u": cuenta caracteres (la ñ vale 1), no bytes
$new_password_ok = false;
$regexNewPassword = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9\s])[^\s]{8,24}$/Du';
if (preg_match($regexNewPassword, $newPassword) === 1) {
    $new_password_ok = true;
}

# Si no cumple, revisa regla por regla para decirle al usuario exactamente qué le falta
if (!$new_password_is_empty && !$new_password_ok) {
    if (!mb_check_encoding($newPassword, 'UTF-8')) {
        $errores[] = 'La contraseña contiene caracteres no válidos.';
    } else {
        $longitud = mb_strlen($newPassword, 'UTF-8');
        $reglas = [
            'Al menos una letra minúscula'  => preg_match('/[a-z]/u', $newPassword) === 1,
            'Al menos una letra mayúscula'  => preg_match('/[A-Z]/u', $newPassword) === 1,
            'Al menos un número'            => preg_match('/\d/u', $newPassword) === 1,
            'Al menos un caracter especial' => preg_match('/[^A-Za-z0-9\s]/u', $newPassword) === 1,
            'No puede contener espacios en blanco ni saltos de línea' => preg_match('/\s/u', $newPassword) === 0,
            "Debe tener una longitud mínima de 8 y 24 caracteres como máximo (tiene $longitud)" => $longitud >= 8 && $longitud <= 24,
        ];
        foreach ($reglas as $regla => $cumple) {
            if (!$cumple) {
                $faltantes[] = $regla;
            }
        }
    }
}

if (!$new_password_is_empty && $newPassword !== $confirmPassword) {
    $errores[] = 'Las contraseñas no coinciden.';
}

# Hay errores: regresa al formulario (sin guardar la contraseña en ningún lado)
if (!empty($errores) || !empty($faltantes)) {
    $_SESSION['errores']   = $errores;
    $_SESSION['faltantes'] = $faltantes;
    header('Location: form.php');
    exit;
}

# Pasó las validaciones. En un sistema real aquí se guardaría password_hash($newPassword, PASSWORD_DEFAULT)
$_SESSION['password_creada'] = true;
header('Location: resultado.php');
exit;
