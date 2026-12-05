<?php
# Funciones que comparten los scripts para restablecer la contraseña
require_once __DIR__ . '/../../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;

# Minutos que dura vigente el enlace (token) para restablecer
const MINUTOS_VIGENCIA = 15;

# Dirección fija del enlace: no se arma con el Host que manda el navegador,
# porque un atacante podría cambiarlo y llevarse el token a su propio sitio
const URL_RESTABLECER = 'http://localhost/public/restablecer/reset-password.php';

function conexion(): PDO
{
    $dsn = 'pgsql:host=postgres-18;port=5432;dbname=notas';

    return new PDO($dsn, 'postgres', 'Password123.', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
}

# Genera un token aleatorio. En la base de datos solo se guarda su hash (nunca en claro)
function generarToken(): string
{
    return bin2hex(random_bytes(32));
}

function hashToken(string $token): string
{
    return hash('sha256', $token);
}

# Regresa el registro del token si existe y no ha expirado; false en cualquier otro caso
function buscarTokenVigente(PDO $pdo, string $token): array|false
{
    if (preg_match('/^[a-f0-9]{64}$/', $token) !== 1) {
        return false;
    }

    $stmt = $pdo->prepare('SELECT id_token, id_usuario FROM token_restablecer
                           WHERE token_hash = :hash
                             AND created_at >= NOW() - make_interval(mins => :minutos)');
    $stmt->execute(['hash' => hashToken($token), 'minutos' => MINUTOS_VIGENCIA]);

    return $stmt->fetch();
}

# Reglas de las contraseñas (las mismas del ejercicio de contraseñas)
function reglasFaltantes(string $password): array
{
    $longitud = mb_strlen($password, 'UTF-8');
    $reglas = [
        'Al menos una letra minúscula'  => preg_match('/[a-z]/u', $password) === 1,
        'Al menos una letra mayúscula'  => preg_match('/[A-Z]/u', $password) === 1,
        'Al menos un número'            => preg_match('/\d/u', $password) === 1,
        'Al menos un caracter especial' => preg_match('/[^A-Za-z0-9\s]/u', $password) === 1,
        'No puede contener espacios en blanco ni saltos de línea' => preg_match('/\s/u', $password) === 0,
        "Debe tener una longitud mínima de 8 y 24 caracteres como máximo (tiene $longitud)" => $longitud >= 8 && $longitud <= 24,
    ];

    $faltantes = [];
    foreach ($reglas as $regla => $cumple) {
        if (!$cumple) {
            $faltantes[] = $regla;
        }
    }
    return $faltantes;
}

# Envía el correo con el enlace para restablecer (Mailpit recibe todos los correos del ambiente)
function enviarEnlace(string $email, string $token): void
{
    $enlace = URL_RESTABLECER . '?token=' . $token;

    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = 'mailpit';
    $mail->Port = 1025;
    $mail->SMTPAuth = false;
    $mail->SMTPAutoTLS = false;
    $mail->CharSet = PHPMailer::CHARSET_UTF8;

    $mail->setFrom('no-responder@modulo10.local', 'App modulo 10');
    $mail->addAddress($email);
    $mail->Subject = 'Restablecer contraseña';

    $mail->isHTML(true);
    $mail->Body = '<p>Recibimos una solicitud para restablecer tu contraseña.</p>'
        . '<p>Para elegir una nueva, abre este enlace:</p>'
        . '<p><a href="' . htmlspecialchars($enlace, ENT_QUOTES, 'UTF-8') . '">'
        . htmlspecialchars($enlace, ENT_QUOTES, 'UTF-8') . '</a></p>'
        . '<p>El enlace vence en ' . MINUTOS_VIGENCIA . ' minutos y solo se puede usar una vez.'
        . ' Si tú no lo solicitaste, ignora este mensaje.</p>';
    $mail->AltBody = "Recibimos una solicitud para restablecer tu contraseña.\n\n"
        . "Para elegir una nueva, abre este enlace:\n$enlace\n\n"
        . 'El enlace vence en ' . MINUTOS_VIGENCIA . " minutos y solo se puede usar una vez.\n"
        . 'Si tú no lo solicitaste, ignora este mensaje.';

    $mail->send();
}
