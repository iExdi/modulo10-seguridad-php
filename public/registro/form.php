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
    <title>Registro al boletín</title>
</head>
<body>
    <h1>Registro al boletín</h1>

    <?php if (!empty($errores)): ?>
        <ul style="color: red;">
            <?php foreach ($errores as $error): ?>
                <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <!-- novalidate: la validación la hace el servidor con filter_input() -->
    <form action="procesar.php" method="post" novalidate>
        <p>
            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre"
                value="<?php echo htmlspecialchars($previo['nombre'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
        </p>
        <p>
            <label for="email">Correo electrónico:</label>
            <input type="email" id="email" name="email"
                value="<?php echo htmlspecialchars($previo['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
        </p>
        <p>
            <label for="edad">Edad:</label>
            <input type="number" id="edad" name="edad"
                value="<?php echo htmlspecialchars($previo['edad'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
        </p>

        <button type="submit">Registrarme</button>
    </form>
</body>
</html>
