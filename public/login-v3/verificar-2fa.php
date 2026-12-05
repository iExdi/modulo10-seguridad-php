<?php
require_once __DIR__ . '/../../vendor/autoload.php';

use PragmaRX\Google2FA\Google2FA;

session_start();

# Solo por POST y solo si ya pasó el primer paso (correo y contraseña)
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['2fa_id_usuario'])) {
    header('Location: login-form.php');
    exit;
}

$max_intentos = 3;          # Intentos permitidos para escribir el código
$tiempo_limite = 5 * 60;    # Segundos para completar el segundo paso

# Cancela el segundo paso: el usuario tendrá que volver a escribir su contraseña
function cancelar2fa(string $mensaje): void
{
    unset($_SESSION['2fa_id_usuario'], $_SESSION['2fa_inicio'], $_SESSION['2fa_intentos']);
    $_SESSION['error'] = $mensaje;
    header('Location: login-form.php');
    exit;
}

if (time() - $_SESSION['2fa_inicio'] > $tiempo_limite) {
    cancelar2fa('El tiempo para escribir el código expiró. Vuelve a iniciar sesión.');
}

# El código debe tener exactamente 6 dígitos
$codigo = filter_input(INPUT_POST, 'codigo', FILTER_VALIDATE_REGEXP, [
    'options' => ['regexp' => '/^\d{6}$/'],
]);

# Establecer la conexión
$dsn = 'pgsql:host=postgres-18;port=5432;dbname=notas';

$pdo = new PDO($dsn, 'postgres', 'Password123.', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

# Secret del usuario que está iniciando sesión
$stmt = $pdo->prepare('SELECT totp_secret FROM usuario WHERE id_usuario = :id AND totp_activo');
$stmt->execute(['id' => $_SESSION['2fa_id_usuario']]);
$registro = $stmt->fetch();

$google2fa = new Google2FA();

if ($codigo && $registro && $google2fa->verifyKey($registro['totp_secret'], $codigo)) {
    # Código correcto: ahora sí inicia la sesión
    $id_usuario = $_SESSION['2fa_id_usuario'];
    unset($_SESSION['2fa_id_usuario'], $_SESSION['2fa_inicio'], $_SESSION['2fa_intentos']);
    session_regenerate_id(true);
    $_SESSION['id_usuario'] = $id_usuario;
    header('Location:./dashboard.php');
    exit;
}

# Código incorrecto: cuenta el intento
$_SESSION['2fa_intentos']++;
$restantes = $max_intentos - $_SESSION['2fa_intentos'];

if ($restantes <= 0) {
    cancelar2fa('Demasiados intentos con un código incorrecto. Vuelve a iniciar sesión.');
}

$_SESSION['error_2fa'] = "El código no es válido. Te quedan $restantes intento(s).";
header('Location: verificar-2fa-form.php');
exit;
