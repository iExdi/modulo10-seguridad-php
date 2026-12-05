<?php
require_once __DIR__ . '/../../vendor/autoload.php';
require_once 'funciones_sesion.php';

use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use PragmaRX\Google2FA\Google2FA;

# Solo un usuario que ya inició sesión puede activar su 2FA
verificarSesionActiva();

$id_usuario = $_SESSION['id_usuario'];
$google2fa = new Google2FA();

# Establecer la conexión
$dsn = 'pgsql:host=postgres-18;port=5432;dbname=notas';

$pdo = new PDO($dsn, 'postgres', 'Password123.', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

$stmt = $pdo->prepare('SELECT email, totp_activo FROM usuario WHERE id_usuario = :id');
$stmt->execute(['id' => $id_usuario]);
$usuario = $stmt->fetch();

# POST: el usuario escribe el código de su app para confirmar que escaneó bien el QR
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$usuario['totp_activo'] && isset($_SESSION['2fa_secret_nuevo'])) {
    $codigo = filter_input(INPUT_POST, 'codigo', FILTER_VALIDATE_REGEXP, [
        'options' => ['regexp' => '/^\d{6}$/'],
    ]);

    if ($codigo && $google2fa->verifyKey($_SESSION['2fa_secret_nuevo'], $codigo)) {
        # (Solo por este ejercicio) el secret se guarda sin cifrar
        $stmt = $pdo->prepare('UPDATE usuario SET totp_secret = :secret, totp_activo = TRUE, updated_at = NOW() WHERE id_usuario = :id');
        $stmt->execute(['secret' => $_SESSION['2fa_secret_nuevo'], 'id' => $id_usuario]);
        unset($_SESSION['2fa_secret_nuevo']);
        $_SESSION['mensaje_2fa'] = 'La verificación en dos pasos quedó activada.';
    } else {
        $_SESSION['error_2fa'] = 'El código no es válido. Revisa que escaneaste el QR y escribe el código actual de la app.';
    }

    header('Location: activar-2fa.php');
    exit;
}

# Baja los mensajes
$mensaje_2fa = $_SESSION['mensaje_2fa'] ?? '';
$error_2fa = $_SESSION['error_2fa'] ?? '';
unset($_SESSION['mensaje_2fa'], $_SESSION['error_2fa']);

# Mientras no esté activado: genera el secret (una sola vez) y su código QR
if (!$usuario['totp_activo']) {
    if (!isset($_SESSION['2fa_secret_nuevo'])) {
        $_SESSION['2fa_secret_nuevo'] = $google2fa->generateSecretKey();
    }
    $secret = $_SESSION['2fa_secret_nuevo'];
    $qrCodeUrl = $google2fa->getQRCodeUrl('App modulo 10', $usuario['email'], $secret);

    $writer = new Writer(new ImageRenderer(new RendererStyle(220), new SvgImageBackEnd()));
    $qrImagen = 'data:image/svg+xml;base64,' . base64_encode($writer->writeString($qrCodeUrl));
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Activar 2FA</title>
    <style>
        .mensaje-error {
            color: #842029;
            background-color: #f8d7da;
            border: 1px solid #f5c2c7;
            padding: 10px;
            border-radius: 4px;
        }
        .mensaje-ok {
            color: #0f5132;
            background-color: #d1e7dd;
            border: 1px solid #badbcc;
            padding: 10px;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <h1>Verificación en dos pasos</h1>

    <?php if ($mensaje_2fa): ?>
        <p class="mensaje-ok"><?php echo htmlspecialchars($mensaje_2fa, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <?php if ($usuario['totp_activo']): ?>
        <p>Tu cuenta ya tiene activada la verificación en dos pasos. La próxima vez que inicies sesión se te pedirá el código de tu app.</p>
    <?php else: ?>
        <?php if ($error_2fa): ?>
            <p class="mensaje-error"><?php echo htmlspecialchars($error_2fa, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <p>1.- Escanea este código QR con Google Authenticator, Authy u otra app de autenticación.</p>
        <img src="<?php echo $qrImagen ?>" alt="Código QR para la app de autenticación" width="220" height="220">

        <p>Si no puedes escanearlo, escribe esta clave en la app: <code><?php echo htmlspecialchars($secret, ENT_QUOTES, 'UTF-8') ?></code></p>

        <form method="post" action="./activar-2fa.php">
            <p>
                <label for="codigo">2.- Escribe el código de 6 dígitos que muestra la app</label>
                <br>
                <input type="text" id="codigo" name="codigo" inputmode="numeric" autocomplete="one-time-code" maxlength="6">
            </p>
            <p>
                <button type="submit">Activar</button>
            </p>
        </form>
    <?php endif; ?>

    <p><a href="./dashboard.php">[Ir al dashboard]</a></p>
</body>
</html>
