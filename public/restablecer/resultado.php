<?php
session_start();

# Baja el mensaje que dejó el paso anterior
$mensaje = $_SESSION['rest_resultado'] ?? '';
$error = $_SESSION['rest_resultado_error'] ?? '';
unset($_SESSION['rest_resultado'], $_SESSION['rest_resultado_error']);

# Sin mensaje no hay nada que mostrar
if (!$mensaje && !$error) {
    header('Location: index.php');
    exit;
}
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
        .mensaje-ok {
            color: #0f5132;
            background-color: #d1e7dd;
            border: 1px solid #badbcc;
            padding: 10px;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <h1>Restablecer contraseña</h1>

    <?php if ($error): ?>
        <p class="mensaje-error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php else: ?>
        <p class="mensaje-ok"><?php echo htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <p><a href="../login-v2/login-form.php">[Ir al login]</a></p>
</body>
</html>
