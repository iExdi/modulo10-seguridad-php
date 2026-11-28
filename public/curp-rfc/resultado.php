<?php
session_start();

if (empty($_SESSION['registro_curp_rfc'])) {
    header('Location: form.php');
    exit;
}

$registro = $_SESSION['registro_curp_rfc'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro exitoso</title>
</head>
<body>
    <h1>Registro de CURP y RFC exitoso</h1>
    <ul>
        <li><strong>CURP:</strong> <?php echo htmlspecialchars($registro['curp'], ENT_QUOTES, 'UTF-8'); ?></li>
        <li><strong>RFC:</strong> <?php echo htmlspecialchars($registro['rfc'], ENT_QUOTES, 'UTF-8'); ?></li>
    </ul>
    <p><a href="form.php">Volver al formulario de captura</a></p>
</body>
</html>
