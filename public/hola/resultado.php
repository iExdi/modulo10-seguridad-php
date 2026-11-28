<?php
session_start();

// Sin nombre en sesión (acceso directo): regresar al formulario
if (empty($_SESSION['nombre'])) {
    header('Location: form.php');
    exit;
}

$nombre = $_SESSION['nombre'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado</title>
</head>
<body>
    <h1>Hola! <?= htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') ?></h1>
    <p><a href="form.php">Regresar al formulario</a></p>
</body>
</html>
