<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pantalla de login...</title>
</head>
<body>
    Pantalla de login...
    <?php
    if (isset($_GET['expirada'])) {
        echo "Tu sesión expiró por inactividad.";
    }
    ?>
</body>
</html>
