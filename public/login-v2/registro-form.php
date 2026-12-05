<?php
session_start();

# Baja los errores y los datos que el usuario ya había escrito
$errores = $_SESSION['registro_errores'] ?? [];
$previo = $_SESSION['registro_previo'] ?? [];
unset($_SESSION['registro_errores'], $_SESSION['registro_previo']);

# Valor anterior de un campo, listo para ponerlo en el HTML
function previo(array $previo, string $campo): string
{
    return htmlspecialchars($previo[$campo] ?? '', ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro</title>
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
    <h1>Crear cuenta</h1>

    <?php if ($errores): ?>
        <div class="mensaje-error">
            <ul>
                <?php foreach ($errores as $error): ?>
                    <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="./registrar.php">
        <p>
            <label for="nombre">Nombre</label>
            <br>
            <input type="text" id="nombre" name="nombre" maxlength="40" required value="<?php echo previo($previo, 'nombre') ?>">
        </p>
        <p>
            <label for="apellidos">Apellidos</label>
            <br>
            <input type="text" id="apellidos" name="apellidos" maxlength="40" required value="<?php echo previo($previo, 'apellidos') ?>">
        </p>
        <p>
            <label for="email">Correo electrónico</label>
            <br>
            <input type="text" id="email" name="email" maxlength="200" required value="<?php echo previo($previo, 'email') ?>">
        </p>
        <p>
            <label for="password">Contraseña</label>
            <br>
            <input type="password" id="password" name="password" required>
        </p>
        <p>
            <label for="confirmacion">Confirmar contraseña</label>
            <br>
            <input type="password" id="confirmacion" name="confirmacion" required>
        </p>
        <p>
            <button type="submit">Registrarme</button>
            <button type="reset">Cancelar</button>
        </p>
    </form>

    <p>La contraseña debe tener de 8 a 24 caracteres, una minúscula, una mayúscula, un número, un caracter especial y sin espacios.</p>

    <p><a href="./login-form.php">[Ya tengo cuenta]</a></p>
</body>
</html>
