<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>~ Pruebas ~</title>
    </head>
    <body>
        <h1>Pruebas 02</h1>

        <?php
            $mensaje = '';
            $saldoValidado = filter_input(INPUT_GET, 'saldo', FILTER_VALIDATE_FLOAT);
            if ($saldoValidado !== false && $saldoValidado != null) {
                $mensaje = "El saldo ha cambiado";
                $_SESSION['saldo'] = $saldoValidado;
            } else {
                if (isset($_SESSION['saldo'])) {
                    $mensaje = "Tu saldo fue recuperado de la sesión.";
                }
            }
        ?>

        <p>
            <?php echo $mensaje; ?>
            <br><br>
            El saldo actual es:
            <?php
                $fmt = new NumberFormatter('es_MX', NumberFormatter::CURRENCY);
                echo $fmt->formatCurrency($_SESSION['saldo'] ?? 0, 'MXN');
            ?>
        </p>
    </body>
</html>
