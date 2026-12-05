<?php
session_start();

$opciones = ['options' => ['min_range' => 1, 'max_range' => 1]];
$expirada = filter_input(INPUT_GET, 'expirada', FILTER_VALIDATE_INT, $opciones);
$finalizada = filter_input(INPUT_GET, 'finalizada', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

# Baja los errores 
$login_error  = $_SESSION['error']  ?? '';
$usr_email_previo = $_SESSION['usr_email_previo'] ?? '';
$mensaje = $_SESSION['mensaje'] ?? '';
unset($_SESSION['error'], $_SESSION['usr_email_previo'], $_SESSION['mensaje']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <style>
        .mensaje-error {
            color: #842029;
            background-color: #f8d7da;
            border: 1px solid #f5c2c7;
            padding: 10px;
            border-radius: 4px;
        }
        .mensaje-ok {
            color: #0f5132;
            background-color: #d1e7dd;
            border: 1px solid #badbcc;
            padding: 10px;
            border-radius: 4px;
        }
        .mensaje-warn {
            color: #000000;
            background-color: #f7eebd;
            border: 1px solid #f8e804;
            padding: 10px;
            border-radius: 4px;
        }        
    </style>
</head>
<body>
    <h1>Iniciar sesión</h1>

    <?php if ($mensaje): ?>
        <p class="mensaje-ok"><?php echo htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <?php if ($login_error): ?>
        <p class="mensaje-error">Las credenciales ingresadas son incorrectas</p>
    <?php endif; ?>

    <?php if ($expirada === 1): ?>
        <p class="mensaje-error">
            La sesión ha expirado. Para continuar vuelva a ingresar sus credenciales.
        </p>
    <?php endif; ?>

    <?php if ($finalizada): ?>
        <p class=mensaje-warn>
            La sesión finalizó el <?php echo date('d-m-Y - H:i', $finalizada) ?>
        </p>
    <?php endif; ?>

    <form method="post" action="./iniciar-sesion.php">
        <p>
            <label for="email">Correo electrónico</label>
            <br>
            <input type="text" name="usr_email" value="<?php echo htmlspecialchars($usr_email_previo, ENT_QUOTES, 'UTF-8') ?>">
        </p>
        <p>
            <label for="clave">Contraseña</label>
            <br>
            <input type="password" name="usr_password">
        </p>
        <p>
            <button type="submit">Iniciar sesión</button>
            <button type="reset">Cancelar</button>
        </p>
    </form>

    <p>
        <a href="./registro-form.php">[Crear cuenta]</a>
        <a href="../restablecer/index.php">[¿Olvidaste tu contraseña?]</a>
    </p>
    
</body>
</html>
