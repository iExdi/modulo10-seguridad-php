<?php
session_start();

if (empty($_SESSION['contenido'])) {
    header('Location: form.php');
    exit;
}

$contenido = $_SESSION['contenido'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nota guardada</title>
</head>
<body>
    <h1>La nota ha sido guardada exitosamente</h1>
    <p><?php echo $contenido; ?></p>
    <p><a href="form.php">Regresar al formulario</a></p>
</body>
</html>
