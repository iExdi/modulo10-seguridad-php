<?php
session_start();
$errores   = $_SESSION['errores'] ?? [];
$faltantes = $_SESSION['faltantes'] ?? [];
unset($_SESSION['errores'], $_SESSION['faltantes']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear contraseña</title>
</head>
<body>
    <h1>Formulario para crear contraseñas</h1>

    <?php if (!empty($errores)): ?>
        <ul style="color: red;">
            <?php foreach ($errores as $error): ?>
                <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <?php if (!empty($faltantes)): ?>
        <div style="color: red;">
            <p>A tu contraseña le falta cumplir con:</p>
            <ul>
                <?php foreach ($faltantes as $regla): ?>
                    <li><?php echo htmlspecialchars($regla, ENT_QUOTES, 'UTF-8'); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- Por seguridad, los campos de contraseña nunca se vuelven a llenar -->
    <form action="procesar.php" method="post">
        <p>
            <label for="new_password">Crea tu contraseña:</label><br>
            <input type="password" id="new_password" name="new_password">
        </p>
        <p>
            <label for="confirm_password">Confirma tu contraseña:</label><br>
            <input type="password" id="confirm_password" name="confirm_password">
        </p>

        <p>Ayuda: La contraseña debe contener:</p>
        <ul>
            <li>Al menos una letra minúscula,</li>
            <li>Al menos una letra mayúscula,</li>
            <li>Al menos un número,</li>
            <li>Al menos un caracter especial,</li>
            <li>No puede contener espacios en blanco ni saltos de línea</li>
            <li>Debe tener una longitud mínima de 8 y 24 caracteres como máximo.</li>
        </ul>

        <button type="submit">Enviar</button>
    </form>
</body>
</html>
