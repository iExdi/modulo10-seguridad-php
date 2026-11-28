<?php
session_start();

if (empty($_SESSION['registro'])) {
    header('Location: form.php');
    exit;
}

$registro = $_SESSION['registro'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro exitoso</title>
</head>
<body>
    <h1>Registro exitoso</h1>
    <!-- nombre ya viene escapado por FILTER_SANITIZE_SPECIAL_CHARS; no se vuelve a escapar -->
    <p>Gracias, <?php echo $registro['nombre']; ?>. Ya estás registrado al boletín.</p>
    <ul>
        <li>Correo: <?php echo htmlspecialchars($registro['email'], ENT_QUOTES, 'UTF-8'); ?></li>
        <li>Edad: <?php echo (int) $registro['edad']; ?> años</li>
    </ul>
    <p><a href="form.php">Regresar al formulario</a></p>
</body>
</html>
