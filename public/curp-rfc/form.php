<?php
session_start();
$errores = $_SESSION['errores'] ?? [];
$previo  = $_SESSION['previo'] ?? [];
unset($_SESSION['errores'], $_SESSION['previo']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro con CURP y RFC</title>
</head>
<body>
    <h1>Formulario de registro con CURP y RFC</h1>

    <?php if (!empty($errores)): ?>
        <ul style="color: red;">
            <?php foreach ($errores as $error): ?>
                <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form action="procesar.php" method="post">
        <p>
            <label for="curp">CURP:</label><br>
            <input type="text" id="curp" name="curp" maxlength="18"
                value="<?php echo htmlspecialchars($previo['curp'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
        </p>
        <p>
            <label for="rfc">RFC:</label><br>
            <input type="text" id="rfc" name="rfc" maxlength="13"
                value="<?php echo htmlspecialchars($previo['rfc'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
        </p>

        <button type="submit">Enviar</button>
    </form>
</body>
</html>
