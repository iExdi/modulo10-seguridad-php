<?php
require_once 'funciones.php';
session_start();

# Cuando no se invoca por POST, regresalo al formulario
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);

if (!$email) {
    $_SESSION['rest_error'] = 'Escribe un correo electrónico válido.';
    $_SESSION['rest_email_previo'] = (string) filter_input(INPUT_POST, 'email');
    header('Location: index.php');
    exit;
}

try {
    $pdo = conexion();

    # 3) Busca al usuario por su email
    $stmt = $pdo->prepare('SELECT id_usuario, email FROM usuario WHERE email = :email');
    $stmt->execute(['email' => $email]);
    $usuario = $stmt->fetch();

    # 4) Si existe: genera el token, guarda su hash y le envía el enlace por correo
    if ($usuario) {
        $token = generarToken();

        # Solo un enlace vigente por usuario: los anteriores dejan de servir
        $stmt = $pdo->prepare('DELETE FROM token_restablecer WHERE id_usuario = :id');
        $stmt->execute(['id' => $usuario['id_usuario']]);

        $stmt = $pdo->prepare('INSERT INTO token_restablecer (id_usuario, token_hash) VALUES (:id, :hash)');
        $stmt->execute(['id' => $usuario['id_usuario'], 'hash' => hashToken($token)]);

        enviarEnlace($usuario['email'], $token);
    }
} catch (Throwable $ex) {
    error_log($ex->getMessage());
}

# Mismo mensaje exista o no el correo: así no se revela qué cuentas existen
$_SESSION['rest_resultado'] = 'Si el correo está registrado, te enviamos un enlace para restablecer tu contraseña. '
    . 'El enlace vence en ' . MINUTOS_VIGENCIA . ' minutos.';
header('Location: resultado.php');
exit;
