<?php
session_start();

// Solo se acepta POST; cualquier otro acceso regresa al formulario
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form.php');
    exit;
}

$nombre = trim($_POST['nombre'] ?? '');

// Letras (con acentos y ñ) y espacios entre palabras
$valido = $nombre !== '' && preg_match('/^\p{L}+(?: \p{L}+)*$/u', $nombre) === 1;

if (!$valido) {
    $_SESSION['error']  = 'El nombre no es válido.';
    $_SESSION['previo'] = $nombre;
    header('Location: form.php');
    exit;
}

$_SESSION['nombre'] = $nombre;
header('Location: resultado.php');
exit;
