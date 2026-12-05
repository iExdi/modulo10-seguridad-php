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
    <title>Nueva nota</title>
</head>
<body>
    <h1>Nueva nota</h1>

    <form action="procesar.php" method="post">
        <label>Contenido:</label>
        <br><br>
        <textarea name="contenido" rows="5" cols="70"><?php echo htmlspecialchars($previo); ?></textarea>
        <br>
        <?php if (!empty($error)): ?>
            <font color="red">
                <?php echo htmlspecialchars($error); ?>
            </font>
        <?php endif; ?>
        <br>

        <em>Se permiten las siguientes etiquetas:<?php echo htmlentities("<b><i><p><br><ul><ol><li>"); ?></em>

        <br><br>
        <button type="submit">Enviar</button>
    </form>
</body>
</html>

