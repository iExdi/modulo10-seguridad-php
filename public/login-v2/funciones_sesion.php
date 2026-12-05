<?php
function verificarSesionActiva($rutaLogin = 'login-form.php')
{
    # 1) Iniciar sesión si no está iniciada
    if (session_status() === PHP_SESSION_NONE) {
        # Configurar cookie antes de iniciar sesión
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => ini_get('session.cookie_path') ?: '/',
            'domain'   => ini_get('session.cookie_domain') ?: '',
            'secure'   => (bool) ini_get('session.cookie_secure'),
            'httponly' => (bool) ini_get('session.cookie_httponly'),
            'samesite' => ini_get('session.cookie_samesite') ?: 'Lax',
        ]);
        session_start();
    }

    # 1.1) Solo entra quien inició sesión
    if (!isset($_SESSION['id_usuario'])) {
        header('Location: ' . $rutaLogin);
        exit;
    }

    # 1.2) Si la contraseña se restableció después de iniciar la sesión, la sesión ya no es válida
    if (!sesionSigueVigente($_SESSION['id_usuario'], $_SESSION['inicio_sesion'] ?? 0)) {
        destruirSesion();
        header('Location: ' . $rutaLogin . '?expirada=1');
        exit;
    }

    # 2) Tiempo de inactividad permitido (en segundos)    
    $tiempo_inactividad = (30 * 60);

    # 3) Verificar inactividad
    if (isset($_SESSION['ultima_actividad'])) {
        $inactivo = time() - $_SESSION['ultima_actividad'];

        if ($inactivo > $tiempo_inactividad) {
            # Destruir sesión
            $_SESSION = [];
            if (ini_get('session.use_cookies')) {
                $params = session_get_cookie_params();
                setcookie(
                    session_name(), '',
                    [
                        'expires'  => time() - 42000,
                        'path'     => $params['path'],
                        'domain'   => $params['domain'],
                        'secure'   => $params['secure'],
                        'httponly' => $params['httponly'],
                        'samesite' => $params['samesite'] ?? 'Lax',
                    ]
                );
            }
            session_destroy();

            # Redirigir al login
            header('Location: ' . $rutaLogin . '?expirada=1');
            exit;
        }
    }

    # 4) Renovar marca de tiempo
    $_SESSION['ultima_actividad'] = time();
}

# Revisa en la base de datos que la sesión se haya iniciado después del último restablecimiento de contraseña
function sesionSigueVigente(int $id_usuario, float $inicio_sesion): bool
{
    $dsn = 'pgsql:host=postgres-18;port=5432;dbname=notas';
    $pdo = new PDO($dsn, 'postgres', 'Password123.', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);

    $stmt = $pdo->prepare('SELECT sesion_valida_desde IS NULL OR sesion_valida_desde <= to_timestamp(:inicio)
                           FROM usuario WHERE id_usuario = :id');
    $stmt->execute(['inicio' => $inicio_sesion, 'id' => $id_usuario]);

    return (bool) $stmt->fetchColumn();
}

# Borra los datos y la cookie de la sesión actual
function destruirSesion(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(), '',
            [
                'expires'  => time() - 42000,
                'path'     => $params['path'],
                'domain'   => $params['domain'],
                'secure'   => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite'] ?? 'Lax',
            ]
        );
    }
    session_destroy();
}
