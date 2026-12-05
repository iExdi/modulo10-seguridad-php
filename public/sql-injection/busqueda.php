<?php
$id_usuario = 1;

$dsn = 'pgsql:host=postgres-18;port=5432;dbname=notas';

$pdo = new PDO($dsn, 'postgres', 'Password123.', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

if (isset($_GET['q'])) {
    $q = $_GET['q'];

    try {
        # Prepared statement: lo que escribe el usuario viaja aparte como dato, nunca dentro del SQL
        $sql = "SELECT * FROM nota WHERE id_usuario = :idUsr AND contenido LIKE :busqueda";
        echo $sql;
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['idUsr' => $id_usuario, 'busqueda' => '%' . $q . '%']);
        $registros = $stmt->fetchall(PDO::FETCH_ASSOC);
    } catch(PDOException $ex) {
        # El error real va al log; al usuario solo un mensaje genérico
        error_log($ex->getMessage());
        http_response_code(500);
        echo 'La petición no pudo ser completada.';
    }
} else {
    $sql = "SELECT * FROM nota WHERE id_usuario = :idUsr";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['idUsr' => $id_usuario]);
    $registros = $stmt->fetchall(PDO::FETCH_ASSOC);
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buscador</title>
</head>
<body>
    <h1>Notas</h1>

    <form method="get" action="./busqueda.php">
        <input type="text" name="q" size="40">
        <button>Buscar</button>
    </form>
    <br>
    <?php if (isset($q)): ?>
        Buscado: <?php echo $q; ?>
    <?php endif; ?>
    <br>
    <?php if (isset($registros) && empty($registros)): ?>
        No hay resultados que coincidan con la palabra buscada
    <?php endif; ?>

    <?php if (!empty($registros)): ?>
        <table border="1" cellpadding="10" cellspacing="0">
            <tr>
                <td>Usuario</td>
                <td>Contenido</td>
                <td>Fecha de creación</td>
                <td>Fecha de actualización</td>
            </tr>
            <?php foreach($registros as $r): ?>
            <tr>
                <td><?php echo $r['id_usuario']; ?></td>
                <td><?php echo $r['contenido']; ?></td>
                <td><?php echo $r['created_at'] ?></td>
                <td><?php echo $r['updated_at']; ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
    <br>
    <?php if (isset($q)): ?>
        <a href="./busqueda.php">[Reset]</a>
    <?php endif; ?>
</body>
</html>
