<?php
require_once 'funciones.php';
session_start();

# Solo con un token vigente
$token = $_SESSION['rest_token'] ?? '';

try {
    $registro = buscarTokenVigente(conexion(), $token);
} catch (PDOException $ex) {
    error_log($ex->getMessage());
    $registro = false;
}

if (!$registro) {
    unset($_SESSION['rest_token']);
    $_SESSION['rest_resultado_error'] = 'El token proporcionado es inválido';
    header('Location: resultado.php');
    exit;
}

# Baja los errores del intento anterior
$errores = $_SESSION['rest_errores'] ?? [];
unset($_SESSION['rest_errores']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva contraseña</title>
    <style>
        .mensaje-error {
            color: #842029;
            background-color: #f8d7da;
            border: 1px solid #f5c2c7;
            padding: 10px;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <h1>Nueva contraseña</h1>

    <?php if ($errores): ?>
        <div class="mensaje-error">
            <ul>
                <?php foreach ($errores as $error): ?>
                    <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="./guardar-contrasena.php">
        <p>
            <label for="password">Nueva contraseña</label>
            <br>
            <input type="password" id="password" name="password" required>
        </p>
        <p>
            <label for="confirmacion">Confirmar contraseña</label>
            <br>
            <input type="password" id="confirmacion" name="confirmacion" required>
        </p>
        <p>
            <button type="submit">Guardar contraseña</button>
        </p>
    </form>

    <p>La contraseña debe tener de 8 a 24 caracteres, una minúscula, una mayúscula, un número, un caracter especial y sin espacios.</p>
</body>
</html>
