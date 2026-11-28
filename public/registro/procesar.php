<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form.php');
    exit;
}

# Usa filter_input para la validación
$email  = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
$edad   = filter_input(INPUT_POST, 'edad', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 18, 'max_range' => 99]
]);
$nombre = filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_SPECIAL_CHARS);

# En caso de encontrar errores, los guarda en un arreglo
$errores = [];
if ($email === null || $email === false) {
    $errores[] = 'La dirección de correo electrónico no es válida.';
}
if ($edad === null || $edad === false) {
    $errores[] = 'Debe ser mayor a 18 años y menor de 99.';
}
if ($nombre === null || trim($nombre) === '') {
    $errores[] = 'El nombre es obligatorio.';
}

# Hay errores: los sube a la sesión junto con lo que escribió el usuario y regresa al formulario
if (!empty($errores)) {
    $_SESSION['errores'] = $errores;
    $_SESSION['previo']  = [
        'nombre' => (string) filter_input(INPUT_POST, 'nombre'),
        'email'  => (string) filter_input(INPUT_POST, 'email'),
        'edad'   => (string) filter_input(INPUT_POST, 'edad'),
    ];
    header('Location: form.php');
    exit;
}

# Pasó las validaciones: guarda los datos y redirige a la página de resultado
$_SESSION['registro'] = [
    'nombre' => trim($nombre),
    'email'  => $email,
    'edad'   => $edad,
];
header('Location: resultado.php');
exit;
