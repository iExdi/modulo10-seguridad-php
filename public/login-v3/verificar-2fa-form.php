<?php
session_start();

# Solo llega aquí quien ya escribió bien su correo y contraseña
if (!isset($_SESSION['2fa_id_usuario'])) {
    header('Location: login-form.php');
    exit;
}

# Baja el error del intento anterior
$error_2fa = $_SESSION['error_2fa'] ?? '';
unset($_SESSION['error_2fa']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Verificación en dos pasos</title>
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
    <h1>Verificación en dos pasos</h1>

    <p>Escribe el código de 6 dígitos que muestra tu app de autenticación.</p>

    <?php if ($error_2fa): ?>
        <p class="mensaje-error"><?php echo htmlspecialchars($error_2fa, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="post" action="./verificar-2fa.php">
        <p>
            <label for="codigo">Código</label>
            <br>
            <input type="text" id="codigo" name="codigo" inputmode="numeric" autocomplete="one-time-code" maxlength="6" autofocus>
        </p>
        <p>
            <button type="submit">Verificar</button>
            <a href="./cerrar-sesion.php">[Cancelar]</a>
        </p>
    </form>
</body>
</html>
