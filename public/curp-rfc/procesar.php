<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form.php');
    exit;
}

# Lee los datos: quita espacios y los pasa a mayúsculas (si no es texto, queda vacío)
$curp = filter_input(INPUT_POST, 'curp');
$rfc  = filter_input(INPUT_POST, 'rfc');
$curp = is_string($curp) ? mb_strtoupper(trim($curp), 'UTF-8') : '';
$rfc  = is_string($rfc) ? mb_strtoupper(trim($rfc), 'UTF-8') : '';

# Expresiones regulares (la "u" final hace que la Ñ cuente como un solo caracter)
$regexCURP = '/^[A-Z][AEIOUX][A-Z]{2}\d{2}(0[1-9]|1[0-2])(0[1-9]|[12]\d|3[01])[HM](AS|BC|BS|CC|CS|CH|CL|CM|DF|DG|GT|GR|HG|JC|MC|MN|MS|NT|NL|OC|PL|QT|QR|SP|SL|SR|TC|TS|TL|VZ|YN|ZS|NE)[B-DF-HJ-NP-TV-Z]{3}[A-Z\d]\d$/iu';
$regexRFC  = '/^[A-ZÑ&]{3,4}\d{2}(0[1-9]|1[0-2])(0[1-9]|[12]\d|3[01])([A-Z\d]{2}[A\d])?$/iu';

# En caso de encontrar errores, los guarda en un arreglo
$errores = [];
if ($curp === '') {
    $errores[] = 'La CURP es obligatoria.';
} elseif (preg_match($regexCURP, $curp) !== 1) {
    $errores[] = 'La CURP no es válida.';
}
if ($rfc === '') {
    $errores[] = 'El RFC es obligatorio.';
} elseif (preg_match($regexRFC, $rfc) !== 1) {
    $errores[] = 'El RFC no es válido.';
}

# Hay errores: regresa al formulario con lo que escribió el usuario
if (!empty($errores)) {
    $_SESSION['errores'] = $errores;
    $_SESSION['previo']  = ['curp' => $curp, 'rfc' => $rfc];
    header('Location: form.php');
    exit;
}

# Pasó las validaciones: guarda los datos y redirige al resultado
$_SESSION['registro_curp_rfc'] = ['curp' => $curp, 'rfc' => $rfc];
header('Location: resultado.php');
exit;
