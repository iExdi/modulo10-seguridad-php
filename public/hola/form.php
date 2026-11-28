<?php
session_start();
$error  = $_SESSION['error']  ?? '';
$previo = $_SESSION['previo'] ?? '';
unset($_SESSION['error'], $_SESSION['previo']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario</title>
</head>
<body>
    <h1>Ingresa tu nombre</h1>

    <form action="procesar.php" method="post">
        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre"
               value="<?php echo htmlspecialchars($previo, ENT_QUOTES, 'UTF-8') ?>">

        <?php if ($error !== ''): ?>
            <p style="color: red;">
                <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <button type="submit">Enviar</button>
    </form>
</body>
</html>

