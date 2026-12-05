<?php
session_start();

# Cuando no se invoca por POST, regresalo al formulario
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: registro-form.php');
    exit;
}

# Reglas de las contraseñas (las mismas del ejercicio de contraseñas)
function reglasFaltantes(string $password): array
{
    $longitud = mb_strlen($password, 'UTF-8');
    $reglas = [
        'Al menos una letra minúscula'  => preg_match('/[a-z]/u', $password) === 1,
        'Al menos una letra mayúscula'  => preg_match('/[A-Z]/u', $password) === 1,
        'Al menos un número'            => preg_match('/\d/u', $password) === 1,
        'Al menos un caracter especial' => preg_match('/[^A-Za-z0-9\s]/u', $password) === 1,
        'No puede contener espacios en blanco ni saltos de línea' => preg_match('/\s/u', $password) === 0,
        "Debe tener una longitud mínima de 8 y 24 caracteres como máximo (tiene $longitud)" => $longitud >= 8 && $longitud <= 24,
    ];

    $faltantes = [];
    foreach ($reglas as $regla => $cumple) {
        if (!$cumple) {
            $faltantes[] = 'Contraseña: ' . $regla;
        }
    }
    return $faltantes;
}

# Recibe los datos (las contraseñas sin trim: un espacio también cuenta)
$nombre = trim((string) filter_input(INPUT_POST, 'nombre'));
$apellidos = trim((string) filter_input(INPUT_POST, 'apellidos'));
$email = trim((string) filter_input(INPUT_POST, 'email'));
$password = (string) filter_input(INPUT_POST, 'password');
$confirmacion = (string) filter_input(INPUT_POST, 'confirmacion');

# Valida: todos los campos son obligatorios
$errores = [];

if ($nombre === '' || mb_strlen($nombre, 'UTF-8') > 40) {
    $errores[] = 'El nombre es obligatorio (máximo 40 caracteres).';
}
if ($apellidos === '' || mb_strlen($apellidos, 'UTF-8') > 40) {
    $errores[] = 'Los apellidos son obligatorios (máximo 40 caracteres).';
}
if (filter_var($email, FILTER_VALIDATE_EMAIL) === false || mb_strlen($email, 'UTF-8') > 200) {
    $errores[] = 'Escribe un correo electrónico válido.';
}
if ($password === '') {
    $errores[] = 'La contraseña es obligatoria.';
} else {
    $errores = array_merge($errores, reglasFaltantes($password));
    if ($password !== $confirmacion) {
        $errores[] = 'La confirmación no coincide con la contraseña.';
    }
}

# Guarda el usuario con la contraseña hasheada
if (!$errores) {
    try {
        $dsn = 'pgsql:host=postgres-18;port=5432;dbname=notas';

        $pdo = new PDO($dsn, 'postgres', 'Password123.', [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);

        $stmt = $pdo->prepare('SELECT 1 FROM usuario WHERE email = :email');
        $stmt->execute(['email' => $email]);

        if ($stmt->fetchColumn()) {
            $errores[] = 'Ese correo ya está registrado. Inicia sesión o restablece tu contraseña.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO usuario (nombre, apellidos, email, passwd)
                                   VALUES (:nombre, :apellidos, :email, :passwd)');
            $stmt->execute([
                'nombre'    => $nombre,
                'apellidos' => $apellidos,
                'email'     => $email,
                'passwd'    => password_hash($password, PASSWORD_DEFAULT),
            ]);
        }
    } catch (PDOException $ex) {
        error_log($ex->getMessage());
        $errores[] = 'Ocurrió un error al guardar tu registro. Intenta más tarde.';
    }
}

# Hay errores: regresa al formulario con lo que ya había escrito (sin las contraseñas)
if ($errores) {
    $_SESSION['registro_errores'] = $errores;
    $_SESSION['registro_previo'] = ['nombre' => $nombre, 'apellidos' => $apellidos, 'email' => $email];
    header('Location: registro-form.php');
    exit;
}

# Registro exitoso: al login con un mensaje (Post-Redirect-Get)
$_SESSION['mensaje'] = 'Tu cuenta se creó correctamente. Ya puedes iniciar sesión.';
$_SESSION['usr_email_previo'] = $email;
header('Location: login-form.php');
exit;
