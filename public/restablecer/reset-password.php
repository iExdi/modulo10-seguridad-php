<?php
require_once 'funciones.php';
session_start();

# Recibe el token del enlace y valida su vigencia
$token = (string) filter_input(INPUT_GET, 'token');

try {
    $registro = buscarTokenVigente(conexion(), $token);
} catch (PDOException $ex) {
    error_log($ex->getMessage());
    $registro = false;
}

# a) Expiró o es inválido: mensaje genérico y el flujo termina
if (!$registro) {
    unset($_SESSION['rest_token']);
    $_SESSION['rest_resultado_error'] = 'El token proporcionado es inválido';
    header('Location: resultado.php');
    exit;
}

# b) Es válido: a la pantalla para la nueva contraseña (el token se guarda en la sesión
#    para que ya no viaje en la URL)
$_SESSION['rest_token'] = $token;
header('Location: nueva-contrasena-form.php');
exit;
