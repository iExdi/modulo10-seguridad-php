<?php
session_start();

# Cuando no se invoca por POST, regresalo al login
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login-form.php');
    exit;
}

# Recibe los datos y valida
$email_recibido = filter_input(INPUT_POST, 'usr_email', FILTER_VALIDATE_EMAIL);
$password_recibido = $_POST['usr_password'] ?? '';

if ($email_recibido === false || empty($password_recibido)) {
    $_SESSION['error']  = 'Las credenciales ingresadas son incorrectas';
    $_SESSION['usr_email_previo'] = $email_recibido;    
    header('Location: login-form.php');
    exit;    
}

# ToDo: Aqui realiza la validacion de credenciales contra la base de datos
# Primero la consulta de la cuenta por el email
# Segundo, verificar la contraseña con password_verify()

# Establecer la conexión
$dsn = 'pgsql:host=postgres-18;port=5432;dbname=notas';

$pdo = new PDO($dsn, 'postgres', 'Password123.', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

# 1: Consulta preparada para buscar SOLAMENTE POR EL LOGIN:
# Completa la consulta
$stmt = $pdo->prepare("SELECT id_usuario AS id, passwd, totp_activo FROM usuario WHERE email = :email");
$stmt->execute(['email' => $email_recibido]);

$registro_usuario = $stmt->fetch(PDO::FETCH_ASSOC);

# ToDo: Cambia false por la validación
# 1) Que la consulta haya devuelto datos
# 2) Que la contraseña coincida, con password_verify()
if ($registro_usuario && password_verify($password_recibido, $registro_usuario['passwd'])) {
    session_start();
    session_regenerate_id(true);

    # 2FA: si el usuario lo tiene activado, todavía falta el código de su app
    if ($registro_usuario['totp_activo']) {
        unset($_SESSION['id_usuario']);
        $_SESSION['2fa_id_usuario'] = $registro_usuario['id'];
        $_SESSION['2fa_inicio'] = time();
        $_SESSION['2fa_intentos'] = 0;
        header('Location:./verificar-2fa-form.php');
        exit;
    }

    $_SESSION['id_usuario'] = $registro_usuario['id'];
    header('Location:./dashboard.php');
    exit;
} 

$_SESSION['error']  = 'Las credenciales ingresadas son incorrectas';
$_SESSION['usr_email_previo'] = $email_recibido;    
header('Location: login-form.php');
exit;    

?>

