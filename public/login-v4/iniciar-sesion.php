<?php
session_start();

# Algoritmo y opciones con los que deben quedar guardadas todas las contraseñas
const ALGORITMO = PASSWORD_DEFAULT;
const OPCIONES_HASH = ['cost' => 12];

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
$stmt = $pdo->prepare("SELECT id_usuario AS id, passwd FROM usuario WHERE email = :email");
$stmt->execute(['email' => $email_recibido]);

$registro_usuario = $stmt->fetch(PDO::FETCH_ASSOC);

# ToDo: Cambia false por la validación
# 1) Que la consulta haya devuelto datos
# 2) Que la contraseña coincida, con password_verify()
if ($registro_usuario && password_verify($password_recibido, $registro_usuario['passwd'])) {
    # 3) La contraseña es correcta: revisar si el hash guardado necesita actualizarse
    if (password_needs_rehash($registro_usuario['passwd'], ALGORITMO, OPCIONES_HASH)) {
        # 4) Generar un hash nuevo con el algoritmo y las opciones actuales
        $nuevo_hash = password_hash($password_recibido, ALGORITMO, OPCIONES_HASH);

        # 5) Actualizar el hash guardado en la base de datos
        $stmt = $pdo->prepare('UPDATE usuario SET passwd = :passwd, updated_at = NOW() WHERE id_usuario = :id');
        $stmt->execute(['passwd' => $nuevo_hash, 'id' => $registro_usuario['id']]);
    }

    session_start();
    session_regenerate_id(true);
    $_SESSION['id_usuario'] = $registro_usuario['id'];
    $_SESSION['inicio_sesion'] = microtime(true);
    header('Location:./dashboard.php');
    exit;
} 

$_SESSION['error']  = 'Las credenciales ingresadas son incorrectas';
$_SESSION['usr_email_previo'] = $email_recibido;    
header('Location: login-form.php');
exit;    

?>

