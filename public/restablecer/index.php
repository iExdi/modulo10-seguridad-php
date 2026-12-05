<?php
session_start();

# Baja el error del intento anterior
$error = $_SESSION['rest_error'] ?? '';
$email_previo = $_SESSION['rest_email_previo'] ?? '';
unset($_SESSION['rest_error'], $_SESSION['rest_email_previo']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Restablecer contraseña</title>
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
    <h1>Restablecer contraseña</h1>

    <?php if ($error): ?>
        <p class="mensaje-error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="post" action="./enviar-enlace.php">
        <p>
            <label for="email">Email</label>
            <br>
            <input type="text" id="email" name="email" size="40" maxlength="200" value="<?php echo htmlspecialchars($email_previo, ENT_QUOTES, 'UTF-8') ?>">
        </p>
        <p>
            <button type="submit">Restablecer</button>
        </p>
    </form>

    <p><a href="../login-v2/login-form.php">[Regresar al login]</a></p>
</body>
</html>
