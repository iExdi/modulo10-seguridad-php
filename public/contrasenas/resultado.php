<?php
session_start();

if (empty($_SESSION['password_creada'])) {
    header('Location: form.php');
    exit;
}

# Se muestra una sola vez
unset($_SESSION['password_creada']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Contraseña creada</title>
</head>
<body>
    <h1>Contraseña creada con éxito</h1>
    <p>Tu contraseña cumple con todas las reglas. Por seguridad no se muestra en pantalla.</p>
    <p><a href="form.php">Volver al formulario</a></p>
</body>
</html>
