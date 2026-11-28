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
$errores = [];
$new_password_is_empty = empty($newPassword);
if ($new_password_is_empty) {
    $errores[] = 'La nueva contraseña es obligatoria';
}

# minúscula, mayúscula, número, caracter especial, sin espacios, de 8 a 24 caracteres
# (la "D" final evita que se cuele un salto de línea al final)
$new_password_ok = false;
$regexNewPassword = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9\s])[^\s]{8,24}$/D';
if (preg_match($regexNewPassword, $newPassword) === 1) {
    $new_password_ok = true;
}
if (!$new_password_is_empty && !$new_password_ok) {
    $errores[] = 'La contraseña no cumple con las reglas indicadas en la ayuda.';
}
if (!$new_password_is_empty && $newPassword !== $confirmPassword) {
    $errores[] = 'Las contraseñas no coinciden.';
}

# Hay errores: regresa al formulario (sin guardar la contraseña en ningún lado)
if (!empty($errores)) {
    $_SESSION['errores'] = $errores;
    header('Location: form.php');
    exit;
}

# Pasó las validaciones. En un sistema real aquí se guardaría password_hash($newPassword, PASSWORD_DEFAULT)
$_SESSION['password_creada'] = true;
header('Location: resultado.php');
exit;
