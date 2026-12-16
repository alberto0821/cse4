<?php
declare(strict_types=1);

require_once __DIR__ . "/lib.php";

// Abrir la sesión existente (con el nombre y parámetros exactos de lib.php) para poder destruirla
iniciar_sesion_segura();
enviar_cabeceras_seguridad();

$metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if (!in_array($metodo, ['GET', 'HEAD', 'POST'], true)) {
    http_response_code(405);
    header('Allow: GET, HEAD, POST');
    exit;
}

// Si la petición es POST, verificar origen y token CSRF antes de cerrar sesión (evita Logout CSRF)
if ($metodo === 'POST') {
    $csrfPost = is_string($_POST['csrf_token'] ?? null) ? $_POST['csrf_token'] : null;

    if (!verificar_origen_peticion() || !verificar_csrf_token($csrfPost)) {
        if (!headers_sent()) {
            header("Location: ../admin/index.php", true, 303);
        }
        exit;
    }
}

// Vaciar variables de sesión en memoria
$_SESSION = [];

// Eliminar la cookie de sesión del navegador con los mismos parámetros seguros
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires'  => time() - 42000,
        'path'     => $params['path'],
        'domain'   => $params['domain'],
        'secure'   => $params['secure'],
        'httponly' => $params['httponly'],
        'samesite' => $params['samesite'] ?? 'Strict',
    ]);
}

// Destruir los datos de sesión en el servidor
if (session_status() === PHP_SESSION_ACTIVE) {
    session_unset();
    session_destroy();
}

// Cabeceras para evitar caché del navegador tras cerrar sesión
if (!headers_sent()) {
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
    header("Location: ../admin/index.php", true, 303);
}
exit;