<?php
$planetas = [
    [
        'nombre' => "Mercurio",
        'descripcion' => "El planeta más cercano al Sol y el más pequeño del sistema solar. No tiene lunas y su superficie está cubierta de cráteres."
    ],
    [
        'nombre' => "Venus",
        'descripcion' => "Similar a la Tierra en tamaño, pero con una atmósfera densa de dióxido de carbono que lo convierte en el planeta más caliente."
    ],
    [
        'nombre' => "Tierra",
        'descripcion' => "El tercer planeta desde el Sol y el único conocido con vida. Tiene agua líquida en su superficie y una atmósfera rica en nitrógeno y oxígeno."
    ],
    [
        'nombre' => "Marte",
        'descripcion' => "Conocido como el planeta rojo por el óxido de hierro de su superficie. Tiene el volcán más grande del sistema solar, el Monte Olimpo."
    ],
    [
        'nombre' => "Júpiter",
        'descripcion' => "El planeta más grande del sistema solar, un gigante gaseoso con la Gran Mancha Roja, una tormenta más grande que la Tierra."
    ],
    [
        'nombre' => "Saturno",
        'descripcion' => "Famoso por sus anillos de hielo y roca. Es un gigante gaseoso con decenas de lunas, entre ellas Titán."
    ],
    [
        'nombre' => "Urano",
        'descripcion' => "Un gigante de hielo que gira de lado, con su eje casi paralelo a su órbita. Su color azul verdoso se debe al metano."
    ],
    [
        'nombre' => "Neptuno",
        'descripcion' => "El planeta más lejano del Sol, un gigante de hielo con los vientos más rápidos registrados en el sistema solar."
    ],
];

$planetaElegido = $_GET['planeta'] ?? null;

if (!is_null($planetaElegido) && array_key_exists($_GET['planeta'], $planetas)) {
    $nombre = $planetas[$planetaElegido]['nombre'];
    $descripcion = $planetas[$planetaElegido]['descripcion'];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Planetas</title>
</head>
<body>
    <h1>Planetas</h1>
    <?php if (!is_null($planetaElegido) && array_key_exists($_GET['planeta'], $planetas)): ?>
        <h2><?php echo $nombre; ?></h2>
        <p><?php echo $descripcion; ?></p>
    <?php else: ?>
        <p>Indique un número válido de planeta (0 al 7) para conocer su descripción.</p>
    <?php endif; ?>
</body>
</html>
