<?php
# Variables de php.ini que controlan la cookie de sesión
$parametros = [
    'session.use_cookies',
    'session.use_only_cookies',
    'session.use_strict_mode',
    'session.cookie_httponly',
    'session.cookie_secure',
    'session.cookie_samesite',
    'session.cookie_lifetime',
    'session.cookie_domain',
    'session.cookie_partitioned',
    'session.cookie_path',
    'session.gc_maxlifetime',
];

# Devuelve el valor como lo muestra var_dump(), por ejemplo: string(1) "1"
function valorIni(string $parametro): string
{
    ob_start();
    var_dump(ini_get($parametro));
    return trim(ob_get_clean());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Configuración de la sesión</title>
</head>
<body>
    <h3>Variables que controlan la cookie de sesión</h3>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Parámetro</th>
            <th>Valor actual</th>
        </tr>
        <?php foreach ($parametros as $parametro): ?>
        <tr>
            <td><?php echo htmlspecialchars($parametro); ?></td>
            <td><?php echo htmlspecialchars(valorIni($parametro)); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
