<?php
require_once 'funciones.php';
session_start();

# Cuando no se invoca por POST, regresalo al inicio
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

# Mensaje genérico cuando el token ya no sirve
function tokenInvalido(): void
{
    unset($_SESSION['rest_token']);
    $_SESSION['rest_resultado_error'] = 'El token proporcionado es inválido';
    header('Location: resultado.php');
    exit;
}

try {
    $pdo = conexion();

    # El token debe seguir vigente al momento de guardar
    $registro = buscarTokenVigente($pdo, $_SESSION['rest_token'] ?? '');
    if (!$registro) {
        tokenInvalido();
    }

    $password = (string) filter_input(INPUT_POST, 'password');
    $confirmacion = (string) filter_input(INPUT_POST, 'confirmacion');

    # i) Valida las reglas de las contraseñas y la confirmación
    $errores = reglasFaltantes($password);
    if ($password !== $confirmacion) {
        $errores[] = 'La confirmación no coincide con la contraseña.';
    }

    if ($errores) {
        $_SESSION['rest_errores'] = $errores;
        header('Location: nueva-contrasena-form.php');
        exit;
    }

    $pdo->beginTransaction();

    # ii) y iii) Genera el hash y lo guarda. sesion_valida_desde invalida las sesiones
    #     que el usuario tenía abiertas (e): las anteriores a este momento ya no sirven
    $stmt = $pdo->prepare('UPDATE usuario
                           SET passwd = :passwd, updated_at = NOW(), sesion_valida_desde = NOW()
                           WHERE id_usuario = :id');
    $stmt->execute([
        'passwd' => password_hash($password, PASSWORD_DEFAULT),
        'id'     => $registro['id_usuario'],
    ]);

    # d) Expira el token (y cualquier otro del usuario)
    $stmt = $pdo->prepare('DELETE FROM token_restablecer WHERE id_usuario = :id');
    $stmt->execute(['id' => $registro['id_usuario']]);

    $pdo->commit();
} catch (PDOException $ex) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log($ex->getMessage());
    $_SESSION['rest_errores'] = ['Ocurrió un error al guardar tu contraseña. Intenta más tarde.'];
    header('Location: nueva-contrasena-form.php');
    exit;
}

unset($_SESSION['rest_token']);
$_SESSION['rest_resultado'] = 'Tu contraseña fue restablecida exitosamente. Ya puedes iniciar sesión con tu nueva contraseña.';
header('Location: resultado.php');
exit;
