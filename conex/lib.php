<?php
declare(strict_types=1);

// Ocultar errores internos al usuario final y registrarlos en el log del servidor
ini_set('display_errors', '0');
ini_set('log_errors', '1');
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

date_default_timezone_set('America/Mexico_City');
setlocale(LC_ALL, "spanish");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as PHPMailerException;

/**
 * Detecta si la petición actual viaja sobre HTTPS (incluyendo proxies reversos).
 */
function es_peticion_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443)
        || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower((string)$_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https');
}

/**
 * Inicia la sesión con parámetros de cookies seguros y control estricto de expiración.
 */
function iniciar_sesion_segura(int $timeoutSegundos = 1800): void
{
    if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
        $esHttps = es_peticion_https();

        // El prefijo __Host- blinda la cookie contra ataques de fijación desde subdominios en HTTPS
        session_name($esHttps ? '__Host-CSESESSID' : 'CSESESSID');

        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        ini_set('session.cookie_httponly', '1');
        ini_set('session.cookie_samesite', 'Strict');

        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'domain'   => '',
            'secure'   => $esHttps,
            'httponly' => true,
            'samesite' => 'Strict',
        ]);
        session_start();
    }

    if (session_status() === PHP_SESSION_ACTIVE) {
        $ahora = time();
        if (isset($_SESSION['_ultima_actividad']) && ($ahora - (int)$_SESSION['_ultima_actividad']) > $timeoutSegundos) {
            session_unset();
            session_destroy();
            session_start();
            session_regenerate_id(true);
        }
        $_SESSION['_ultima_actividad'] = $ahora;

        if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
    }
}

/**
 * Verifica el token CSRF recibido en peticiones POST de forma resistente a Timing Attacks.
 */
function verificar_csrf_token(?string $tokenRecibido): bool
{
    if (
        session_status() !== PHP_SESSION_ACTIVE ||
        empty($_SESSION['csrf_token']) ||
        !is_string($_SESSION['csrf_token']) ||
        !is_string($tokenRecibido) ||
        $tokenRecibido === ''
    ) {
        return false;
    }

    return hash_equals($_SESSION['csrf_token'], $tokenRecibido);
}

/**
 * Valida que el origen de la petición sea del mismo sitio.
 */
function verificar_origen_peticion(): bool
{
    $secFetchSite = strtolower((string)($_SERVER['HTTP_SEC_FETCH_SITE'] ?? 'same-origin'));
    return in_array($secFetchSite, ['same-origin', 'same-site', 'none'], true);
}

/**
 * Genera o recupera el nonce CSP único de la petición actual.
 */
function obtener_csp_nonce(): string
{
    static $nonce = null;
    if ($nonce === null) {
        $nonce = base64_encode(random_bytes(16));
    }
    return $nonce;
}

/**
 * Envía las cabeceras de seguridad HTTP estándar de la aplicación.
 */
function enviar_cabeceras_seguridad(string $cspNonce = ''): void
{
    if (headers_sent()) {
        return;
    }

    if ($cspNonce === '') {
        $cspNonce = obtener_csp_nonce();
    }

    header('X-Frame-Options: DENY');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
    header('Cross-Origin-Opener-Policy: same-origin');
    header('Cross-Origin-Resource-Policy: same-origin');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
    header(
        "Content-Security-Policy: default-src 'self'; " .
        "script-src 'self' 'nonce-{$cspNonce}' https://cdn.jsdelivr.net https://code.jquery.com; " .
        "style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net; " .
        "img-src 'self' https://www.azc.uam.mx data:; " .
        "font-src 'self' https://cdn.jsdelivr.net; " .
        "connect-src 'self'; " .
        "frame-ancestors 'none'; base-uri 'self'; form-action 'self';"
    );
}

/**
 * Calcula de forma segura la ruta relativa hacia la raíz evitando Directory Traversal.
 */
function obtener_ruta_nivel(int $niv): string
{
    return ($niv > 0 && $niv <= 4) ? str_repeat('../', $niv) : './';
}

/**
 * Permite únicamente rutas relativas internas válidas o URLs HTTPS bajo uam.mx.
 */
function esUrlSegura(string $url): bool
{
    $url = trim($url);
    if ($url === '' || $url === '#') {
        return $url === '#';
    }

    if (
        preg_match('/[\x00-\x1F\x7F]/', $url) ||
        preg_match('/^(javascript|data|vbscript|file):/i', $url) ||
        str_starts_with($url, '//') ||
        str_contains($url, '..') ||
        str_contains($url, '\\')
    ) {
        return false;
    }

    // Ruta relativa interna (ej. index.php, tramites_lic.php, subcarpeta/archivo.php)
    if (!preg_match('/^[a-zA-Z][a-zA-Z0-9+\-.]*:/', $url)) {
        return (bool)preg_match('/^[a-zA-Z0-9_\-\/\.\?\=\&\#]+$/', $url);
    }

    $partes = parse_url($url);
    if (!is_array($partes) || ($partes['scheme'] ?? '') !== 'https') {
        return false;
    }

    $host = strtolower((string)($partes['host'] ?? ''));
    return $host === 'uam.mx' || str_ends_with($host, '.uam.mx');
}

/**
 * Redirige de manera segura a conex/salir.php según el nivel de directorio.
 */
function redirigir_salida_cse(int $niv = 1): never
{
    $cadniv = obtener_ruta_nivel($niv);
    if (!headers_sent()) {
        header('Location: ' . $cadniv . 'conex/salir.php', true, 303);
    }
    exit();
}

/**
 * Redirige de manera segura a conex/err_reg.php con parámetros validados.
 */
function redirigir_error_cse(
    int $niv,
    int $errCode,
    int $tipo = 1,
    string $pagRetorno = '../admin/index.php',
    string $mat = '',
    string $cred = ''
): never {
    $cadniv = obtener_ruta_nivel($niv);
    $query  = [
        'ErrCode' => $errCode,
        'Tipo'    => $tipo,
        'Pag'     => $pagRetorno,
    ];

    if ($mat !== '' && preg_match('/^[a-zA-Z0-9]{1,20}$/', $mat)) {
        $query['Mat'] = $mat;
    }
    if ($cred !== '' && preg_match('/^\d{1,5}$/', $cred)) {
        $query['Cred'] = $cred;
    }

    if (!headers_sent()) {
        header('Location: ' . $cadniv . 'conex/err_reg.php?' . http_build_query($query), true, 303);
    }
    exit();
}

/**
 * Verifica que exista una sesión autenticada válida, huella consistente (IP y User-Agent),
 * opcionalmente valida permisos sobre archivos permitidos y devuelve el menú agrupado.
 *
 * @param int $niv Nivel relativo hacia la raíz (ej. 1 para /admin/)
 * @param array<int, string> $archivosPermitidos Lista de archivos válidos en el menú para autorizar acceso
 * @param bool $redirigirEnFallo Si es true, redirige a salir.php cuando falla la validación
 * @return array{valida: bool, menu: array<int, array{nombre: string, items: array<int, array{nombre: string, url: string, icono: string}>}>}
 */
function verificar_sesion_cse(int $niv = 1, array $archivosPermitidos = [], bool $redirigirEnFallo = true): array
{
    $esAjax   = strtolower((string)($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '')) === 'xmlhttprequest';
    $uaActual = hash('sha256', (string)($_SERVER['HTTP_USER_AGENT'] ?? ''));

    $sesionValida = (
        session_status() === PHP_SESSION_ACTIVE &&
        ($_SESSION['Usuario'] ?? '') === 'sesion iniciada' &&
        !empty($_SESSION['Economico']) &&
        preg_match('/^\d{1,10}$/', (string)$_SESSION['Economico']) &&
        ($_SESSION['IP'] ?? '') === ($_SERVER['REMOTE_ADDR'] ?? '') &&
        hash_equals((string)($_SESSION['UA'] ?? ''), $uaActual)
    );

    if (!$sesionValida) {
        if ($redirigirEnFallo && !$esAjax) {
            redirigir_salida_cse($niv);
        }
        return ['valida' => false, 'menu' => []];
    }

    $tienePermiso    = empty($archivosPermitidos);
    $permitidosLower = array_map('strtolower', $archivosPermitidos);
    $menuAgrupado    = [];

    if (!empty($_SESSION['MenuOpciones']) && is_array($_SESSION['MenuOpciones'])) {
        foreach ($_SESSION['MenuOpciones'] as $opcion) {
            if (!is_array($opcion)) {
                continue;
            }

            $urlOpcion  = trim((string)($opcion['url'] ?? ''));
            $rutaLimpia = basename((string)parse_url($urlOpcion, PHP_URL_PATH));

            if ($rutaLimpia !== '' && in_array(strtolower($rutaLimpia), $permitidosLower, true)) {
                $tienePermiso = true;
            }

            $secId = (int)($opcion['seccion'] ?? 0);
            if ($secId <= 0) {
                continue;
            }

            if (!isset($menuAgrupado[$secId])) {
                $menuAgrupado[$secId] = [
                    'nombre' => (string)($opcion['nombre_seccion'] ?? ''),
                    'items'  => [],
                ];
            }

            $iconoLimpio = trim((string)preg_replace('/[^a-zA-Z0-9\-\s_]/', '', (string)($opcion['icono'] ?? '')));

            $menuAgrupado[$secId]['items'][] = [
                'nombre' => (string)($opcion['nombre_opcion'] ?? ''),
                'url'    => esUrlSegura($urlOpcion) ? $urlOpcion : '#',
                'icono'  => $iconoLimpio,
            ];
        }
    }

    if (!$tienePermiso) {
        if ($redirigirEnFallo && !$esAjax) {
            redirigir_salida_cse($niv);
        }
        return ['valida' => false, 'menu' => []];
    }

    return [
        'valida' => true,
        'menu'   => $menuAgrupado,
    ];
}

/**
 * Envía correos electrónicos institucionales mediante PHPMailer.
 *
 * @param int $niv Nivel relativo respecto a la raíz del proyecto (1 para /admin/, 0 para raíz)
 * @param string|array $destinatarios Correo(s) principal(es)
 * @param string $asunto Asunto del mensaje
 * @param string $cuerpoHtml Cuerpo HTML del correo
 * @param array $cc Lista opcional de correos en copia
 * @param array $imagenesEmbebidas Mapa ['cid' => 'ruta/fisica/archivo.png']
 * @param string $correoEmisor Correo remitente institucional
 * @param string $nombreEmisor Nombre visible del remitente
 * @return array{ok: bool, error: string}
 */
function enviar_correo_cse(
    int $niv,
    $destinatarios,
    string $asunto,
    string $cuerpoHtml,
    array $cc = [],
    array $imagenesEmbebidas = [],
    string $correoEmisor = 'credencial.cse@azc.uam.mx',
    string $nombreEmisor = 'UAM Azcapotzalco - CSE - Sección Análisis y Programación Escolar'
): array {
    $cadniv        = obtener_ruta_nivel($niv);
    $basePhpMailer = $cadniv . 'PHPMailer/src/';

    if (!is_file($basePhpMailer . 'PHPMailer.php')) {
        error_log('No se encontró PHPMailer en: ' . $basePhpMailer);
        return ['ok' => false, 'error' => 'No se encontró PHPMailer en ' . $basePhpMailer];
    }

    require_once $basePhpMailer . 'Exception.php';
    require_once $basePhpMailer . 'PHPMailer.php';
    require_once $basePhpMailer . 'SMTP.php';

    $validarCorreo = static function (string $correo): ?string {
        $limpio = trim((string)(preg_replace('/[\x00-\x1F\x7F\s]+/', '', $correo) ?? ''));
        if ($limpio === '') {
            return null;
        }
        return filter_var($limpio, FILTER_VALIDATE_EMAIL) !== false ? $limpio : null;
    };

    $emisorValido = $validarCorreo($correoEmisor);
    if ($emisorValido === null) {
        return ['ok' => false, 'error' => 'Dirección de correo emisor no válida.'];
    }

    $listaDestinatarios   = is_array($destinatarios) ? $destinatarios : [$destinatarios];
    $destinatariosValidos = [];
    foreach ($listaDestinatarios as $dest) {
        $valido = $validarCorreo((string)$dest);
        if ($valido !== null) {
            $destinatariosValidos[strtolower($valido)] = $valido;
        }
    }

    if (empty($destinatariosValidos)) {
        return ['ok' => false, 'error' => 'No se proporcionó ningún destinatario válido.'];
    }

    $asuntoLimpio = trim((string)(preg_replace('/[\r\n\0]+/', ' ', $asunto) ?? ''));
    if ($asuntoLimpio === '') {
        return ['ok' => false, 'error' => 'El asunto del correo no puede estar vacío.'];
    }

    $mail = new PHPMailer(true);

    try {
        $mail->SMTPDebug   = 0;
        $mail->isSMTP();
        $mail->Host        = 'smtp.azc.uam.mx';
        $mail->SMTPAuth    = false;
        $mail->SMTPAutoTLS = false;
        $mail->Port        = 25;
        $mail->Timeout     = 15;
        $mail->CharSet     = 'UTF-8';
        $mail->Encoding    = 'base64';

        $mail->setFrom($emisorValido, $nombreEmisor);

        foreach ($destinatariosValidos as $correoDestino) {
            $mail->addAddress($correoDestino);
        }

        $ccAgregados = [];
        foreach ($cc as $correoCc) {
            $ccValido = $validarCorreo((string)$correoCc);
            if ($ccValido !== null) {
                $claveCc = strtolower($ccValido);
                if (!isset($ccAgregados[$claveCc])) {
                    $mail->addCC($ccValido);
                    $ccAgregados[$claveCc] = true;
                }
            }
        }

        foreach ($imagenesEmbebidas as $cid => $rutaImagen) {
            $cidLimpio = preg_replace('/[^a-zA-Z0-9_\-]/', '', (string)$cid) ?? '';
            if ($cidLimpio !== '' && is_string($rutaImagen) && is_file($rutaImagen)) {
                $mail->addEmbeddedImage($rutaImagen, $cidLimpio);
            }
        }

        $mail->isHTML(true);
        $mail->Subject = $asuntoLimpio;
        $mail->Body    = $cuerpoHtml;
        $mail->AltBody = trim(html_entity_decode(
            strip_tags(str_replace(['<br>', '<br/>', '<br />', '</div>', '</li>'], "\n", $cuerpoHtml)),
            ENT_QUOTES | ENT_HTML5,
            'UTF-8'
        ));

        $mail->send();
        return ['ok' => true, 'error' => ''];
    } catch (PHPMailerException $e) {
        $detalleError = ($mail->ErrorInfo !== '') ? $mail->ErrorInfo : $e->getMessage();
        error_log('Error PHPMailer en enviar_correo_cse: ' . $detalleError);
        return ['ok' => false, 'error' => $detalleError];
    } catch (Throwable $e) {
        error_log('Error general en enviar_correo_cse: ' . $e->getMessage());
        return ['ok' => false, 'error' => $e->getMessage()];
    }
}

/**
 * Carga y valida las opciones del menú permitidas para el usuario en $_SESSION['MenuOpciones'].
 */
function revusucse(int $niv, string $numeco): bool
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        return false;
    }

    $numeco = trim($numeco);
    if (!preg_match('/^\d{1,10}$/', $numeco)) {
        return false;
    }

    $cadniv = obtener_ruta_nivel($niv);
    require_once $cadniv . "conex/cnnServEsc.php";

    $conectID = null;
    $stmt     = null;

    try {
        $conectID = crearConexionEsc();
        if (!($conectID instanceof mysqli)) {
            return false;
        }

        mysqli_set_charset($conectID, 'utf8mb4');

        $sql = "SELECT m.seccion, m.nombre_seccion, m.nombre_opcion, m.url, m.icono
                FROM menu_opciones m
                INNER JOIN usuario_permisos up ON m.id_opcion = up.id_opcion
                WHERE up.id_usuario = ?
                ORDER BY m.seccion ASC, m.orden ASC";

        $stmt = mysqli_prepare($conectID, $sql);
        mysqli_stmt_bind_param($stmt, "s", $numeco);
        mysqli_stmt_execute($stmt);

        $resultado    = mysqli_stmt_get_result($stmt);
        $opcionesMenu = [];

        while ($row = mysqli_fetch_assoc($resultado)) {
            $url = trim((string)($row['url'] ?? ''));
            if (!esUrlSegura($url)) {
                continue;
            }

            $icono = preg_replace('/[^a-zA-Z0-9\-\s_]/', '', (string)($row['icono'] ?? ''));

            $opcionesMenu[] = [
                'seccion'        => (int)($row['seccion'] ?? 0),
                'nombre_seccion' => trim((string)($row['nombre_seccion'] ?? '')),
                'nombre_opcion'  => trim((string)($row['nombre_opcion'] ?? '')),
                'url'            => $url,
                'icono'          => trim((string)$icono),
            ];
        }

        mysqli_free_result($resultado);

        if (empty($opcionesMenu)) {
            unset($_SESSION['MenuOpciones']);
            return false;
        }

        $_SESSION['MenuOpciones'] = $opcionesMenu;
        return true;

    } catch (Throwable $e) {
        error_log('Error en revusucse: ' . $e->getMessage());
        return false;
    } finally {
        if ($stmt instanceof mysqli_stmt) {
            mysqli_stmt_close($stmt);
        }
        if ($conectID instanceof mysqli) {
            mysqli_close($conectID);
        }
    }
}

/**
 * Valida las credenciales contra RADIUS / CAR protegiendo contra SQLi, Timing Attacks y Session Fixation.
 */
function validar_login(int $niv, string $nombre_eco, string $clave_rfc): bool
{
    $nombre_eco = trim($nombre_eco);
    if (!preg_match('/^\d{1,10}$/', $nombre_eco) || $clave_rfc === '' || strlen($clave_rfc) > 128) {
        return false;
    }

    $cadniv = obtener_ruta_nivel($niv);
    require_once $cadniv . "conex/cnnServCar.php";

    $conectID  = null;
    $stmt      = null;
    $hashDummy = '$2y$10$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.ztMG';

    try {
        $conectID = crearConexionCar();
        if (!($conectID instanceof mysqli)) {
            return false;
        }

        mysqli_set_charset($conectID, 'utf8mb4');

        $sql  = "SELECT Password FROM radcheck WHERE UserName = ? LIMIT 1";
        $stmt = mysqli_prepare($conectID, $sql);
        mysqli_stmt_bind_param($stmt, "s", $nombre_eco);
        mysqli_stmt_execute($stmt);

        $resultado = mysqli_stmt_get_result($stmt);
        $row       = mysqli_fetch_assoc($resultado);
        mysqli_free_result($resultado);

        $contraBD      = ($row && !empty($row['Password'])) ? (string)$row['Password'] : $hashDummy;
        $usuarioExiste = ($row && !empty($row['Password']));

        if (str_starts_with($contraBD, '$2y$') || str_starts_with($contraBD, '$argon2')) {
            $esValida = password_verify($clave_rfc, $contraBD);
        } else {
            $contraEncryp = crypt($clave_rfc, $contraBD);
            $esValida     = is_string($contraEncryp) && hash_equals($contraBD, $contraEncryp);
        }

        $autenticado = $usuarioExiste && $esValida;

        if ($autenticado && session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $autenticado;

    } catch (Throwable $e) {
        error_log('Error en validar_login: ' . $e->getMessage());
        return false;
    } finally {
        if ($stmt instanceof mysqli_stmt) {
            mysqli_stmt_close($stmt);
        }
        if ($conectID instanceof mysqli) {
            mysqli_close($conectID);
        }
    }
}

/**
 * Función auxiliar para procesar y formatear claves de trimestre UAM.
 */
function procesar_trimestre($entrada, bool $abreviado = false)
{
    $mapa = $abreviado
        ? ['1' => 'I', '2' => 'P', '3' => 'O']
        : ['1' => ' - Invierno', '2' => ' - Primavera', '3' => ' - Oto&ntilde;o'];

    $default = $abreviado ? 'O' : ' - Oto&ntilde;o';

    $transformar = static function ($valor) use ($mapa, $default): string {
        $str = (string)$valor;
        $len = strlen($str);

        $offset   = ($len === 5) ? 2 : (($len === 4) ? 1 : 0);
        $year     = substr($str, $offset, 2);
        $trimband = substr($str, -1);

        return $year . ($mapa[$trimband] ?? $default);
    };

    return is_array($entrada) ? array_map($transformar, $entrada) : $transformar($entrada);
}

function trimc($entrada)
{
    return procesar_trimestre($entrada, false);
}

function trima($entrada)
{
    return procesar_trimestre($entrada, true);
}

/**
 * Genera la cabecera HTML y el menú de navegación de la CSE.
 * (Todas las clases de Bootstrap 6 y estructura de <div> conservadas intactas).
 */
function pcse(
    int $niv = 0,
    int $tipo = 0,
    string $csrfToken = '',
    array $menuAgrupado = [],
    string $cspNonce = ''
): string {
    iniciar_sesion_segura();

    if ($cspNonce === '') {
        $cspNonce = obtener_csp_nonce();
    }

    if ($csrfToken === '') {
        $csrfToken = $_SESSION['csrf_token'] ?? bin2hex(random_bytes(32));
    }

    enviar_cabeceras_seguridad($cspNonce);

    $cadniv      = obtener_ruta_nivel($niv);
    $esc         = static fn(string $texto): string => htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $tokenSeguro = $esc($csrfToken);

    $cabecera1 = '<!DOCTYPE html>
<html lang="es-MX" class="h-100">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>Coordinaci&oacute;n de Sistemas Escolares</title>
<meta name="csrf-param" content="csrf_token">
<meta name="csrf-token" content="' . $tokenSeguro . '">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" crossorigin="anonymous">
<link href="' . $cadniv . 'css/site2.css" rel="stylesheet">
</head>
<body class="d-flex flex-column h-100">
<header>
  <div class="containers">
    <div class="barraRoja">
      <div class="barraRoja__tools">
        <div class="tool__link-accesos">
          <a class="tool__link" style="text-decoration: none;" href="https://www.uam.mx/calendario/index.html" target="_blank" rel="noopener noreferrer"><img class="tool__link-img" src="https://www.azc.uam.mx/imgs/icons/calendario.png" alt=""><span>Calendario Escolar</span></a>
          <a class="tool__link" style="text-decoration: none;" href="https://www.azc.uam.mx/directorio-uama" target="_blank" rel="noopener noreferrer"><img class="tool__link-img" src="https://www.azc.uam.mx/imgs/icons/telefono.png" alt=""><span>Directorio</span></a>
          <a class="tool__link" style="text-decoration: none;" href="https://mail.google.com/a/azc.uam.mx" target="_blank" rel="noopener noreferrer"><img class="tool__link-img" src="https://www.azc.uam.mx/imgs/icons/correo.png" alt=""><span>Correo Institucional</span></a>
        </div>
        <div class="tool__link-redes">
          <a href="https://www.azc.uam.mx/buscar" title="Buscar..." target="_blank" rel="noopener noreferrer"><img src="' . $cadniv . 'imgs/logos/buscar.png" alt="Buscar"></a>
          <a href="https://www.facebook.com/cse.azc.uam/" title="Facebook" target="_blank" rel="noopener noreferrer"><img src="https://www.azc.uam.mx/imgs/icons/facebook.png" alt="Facebook"></a>
          <a href="#" title="CSE" target="_self"><img src="' . $cadniv . 'imgs/logos/door_in.png" alt="Acceso"></a>
        </div>
      </div>
    </div>
    <div class="menu2">
      <div class="menu__logo"><a href="https://www.azc.uam.mx/" title="UAM Azcapotzalco" target="_blank" rel="noopener noreferrer"><img id="imgCSE" class="img-fluid" src="' . $cadniv . 'imgs/logos/uam.png" alt="UAM"></a></div>
      <div>
        <nav class="navbar navbar-expand sticky-top --bs-white">
          <div class="container-fluid">
            <a class="navbar-brand" href="#"><img src="' . $cadniv . 'imgs/logos/cse.svg" alt="CSE" width="40" height="24"></a>
            <div class="nav-overflow" data-bs-toggle="nav-overflow">
              <ul class="nav navbar-nav">';

    $itemsMenu = '';

    if ($tipo === 0) {
        $itemsMenu = '
                <li class="nav-item">
                  <button class="nav-link" type="button" data-bs-toggle="menu" aria-expanded="false">Licenciatura</button>
                  <div class="menu">
                    <a class="menu-item" href="https://admision.uam.mx/" target="_blank" rel="noopener noreferrer">Admisi&oacute;n</a>
                    <a class="menu-item" href="#" target="_self">Nuevo ingreso</a>
                    <a class="menu-item" href="https://www.uam.mx/licenciaturas/licenciaturas_por_unidad.html" target="_blank" rel="noopener noreferrer">Planes y programas de estudio</a>
                    <a class="menu-item" href="https://www.uam.mx/calendario/index.html" target="_blank" rel="noopener noreferrer">Calendario Escolar</a>
                    <a class="menu-item" href="' . $cadniv . 'tramites_lic.php" target="_self">Tr&aacute;mites escolares</a>
                    <a class="menu-item" href="#" target="_self">Estad&iacute;sticas</a>
                    <a class="menu-item" href="https://becas.uam.mx/" target="_blank" rel="noopener noreferrer">Becas UAM</a>
                    <a class="menu-item" href="https://dse.uam.mx/claves-dgp-sep/" target="_blank" rel="noopener noreferrer">Claves SEP</a>
                    <a class="menu-item" href="https://alumnosa.uam.mx:8443/sae/" target="_blank" rel="noopener noreferrer">M&oacute;dulo de Informaci&oacute;n Escolar</a>
                  </div>
                </li>
                <li class="nav-item">
                  <button class="nav-link" type="button" data-bs-toggle="menu" aria-expanded="false">Posgrado</button>
                  <div class="menu">
                    <a class="menu-item" href="#" target="_self">Nuevo ingreso</a>
                    <a class="menu-item" href="https://www.uam.mx/posgrados/maestrias.html" target="_blank" rel="noopener noreferrer">Planes y programas de estudio</a>
                    <a class="menu-item" href="https://www.uam.mx/calendario/index.html" target="_blank" rel="noopener noreferrer">Calendario Escolar</a>
                    <a class="menu-item" href="' . $cadniv . 'tramites_pos.php" target="_self">Tr&aacute;mites escolares</a>
                    <a class="menu-item" href="#" target="_self">Estad&iacute;sticas</a>
                    <a class="menu-item" href="https://becas.uam.mx/" target="_blank" rel="noopener noreferrer">Becas UAM</a>
                    <a class="menu-item" href="https://dse.uam.mx/claves-dgp-sep/" target="_blank" rel="noopener noreferrer">Claves SEP</a>
                    <a class="menu-item" href="https://siae.uam.mx:8443/sae/pos/EPRCWBUGI001" target="_self">M&oacute;dulo de Informaci&oacute;n Escolar</a>
                  </div>
                </li>
                <li class="nav-item">
                  <button class="nav-link" type="button" data-bs-toggle="menu" aria-expanded="false">Titulaci&oacute;n y Egresados</button>
                  <div class="menu">
                    <a class="menu-item" href="' . $cadniv . 'seguimiento.php" target="_self">Seguimiento de tu certificado,<br>t&iacute;tulo o grado acad&eacute;mico</a>
                    <a class="menu-item" href="' . $cadniv . 'tramites_egre.php" target="_self">Tr&aacute;mites escolares</a>
                    <a class="menu-item" href="#" target="_self">Estad&iacute;sticas</a>
                    <a class="menu-item" href="https://siae.uam.mx:8443/sae/egr/AERCWBEGM001" target="_self">M&oacute;dulo de Egresados</a>
                  </div>
                </li>
                <li class="nav-item">
                  <button class="nav-link" type="button" data-bs-toggle="menu" aria-expanded="false">Acad&eacute;micos</button>
                  <div class="menu">
                    <a class="menu-item" href="#" target="_blank" rel="noopener noreferrer">Firma electr&oacute;nica</a>
                    <a class="menu-item" href="https://www.uam.mx/calendario/index.html" target="_blank" rel="noopener noreferrer">Calendario Escolar</a>
                    <a class="menu-item" href="#" target="_self">Estad&iacute;sticas</a>
                    <a class="menu-item" href="https://sae.uam.mx/siae/acceso_siia.html" target="_blank" rel="noopener noreferrer">M&oacute;dulo de acad&eacute;micos</a>
                  </div>
                </li>
                <li class="nav-item">
                  <button class="nav-link" type="button" data-bs-toggle="menu" aria-expanded="false">CSE</button>
                  <div class="menu">
                    <a class="menu-item" href="presentacion.php" target="_self">Presentaci&oacute;n</a>
                    <a class="menu-item" href="#" target="_self">Secci&oacute;n de Registro Escolar</a>
                    <a class="menu-item" href="#" target="_self">Secci&oacute;n de Registro Acad&eacute;mico</a>
                    <a class="menu-item" href="#" target="_self">Secci&oacute;n de An&aacute;lisis<br>y Programaci&oacute;n Escolar</a>
                    <hr class="menu-divider">
                    <a class="menu-item" href="https://www.uam.mx/legislacion/index.html" target="_blank" rel="noopener noreferrer">Legislaci&oacute;n</a>
                    <a class="menu-item" href="#" target="_self">Directorio</a>
                    <a class="menu-item" href="#" target="_self">Preguntas frecuentes</a>
                  </div>
                </li>';
    } else {
        foreach ($menuAgrupado as $seccion) {
            if (!is_array($seccion)) {
                continue;
            }
            $nombreSeccion = $esc((string)($seccion['nombre'] ?? 'Sección'));
            $itemsMenu .= '
                <li class="nav-item">
                  <button class="nav-link" type="button" data-bs-toggle="menu" aria-expanded="false">' . $nombreSeccion . '</button>
                  <div class="menu">';

            $items = is_array($seccion['items'] ?? null) ? $seccion['items'] : [];
            foreach ($items as $item) {
                if (!is_array($item)) {
                    continue;
                }
                $rawUrl     = (string)($item['url'] ?? '#');
                $urlItem    = esUrlSegura($rawUrl) ? $esc($rawUrl) : '#';
                $nombreItem = $esc((string)($item['nombre'] ?? ''));
                $iconoRaw   = trim((string)preg_replace('/[^a-zA-Z0-9\- ]/', '', (string)($item['icono'] ?? '')));

                $itemsMenu .= '
                    <a class="menu-item" href="' . $urlItem . '" target="_self">';

                if ($iconoRaw !== '') {
                    $itemsMenu .= '<i class="' . $esc($iconoRaw) . '"></i> ';
                }

                $itemsMenu .= $nombreItem . '</a>';
            }

            $itemsMenu .= '
                  </div>
                </li>';
        }
    }

    $cierreCabecera = '
              </ul>
            </div>
          </div>
        </nav>
      </div>
    </div>
  </div>
</header>
<main role="main" class="flex-shrink-0">
  <div class="containers">
    <div class="site-index">
      <div class="body-content">
';

    return $cabecera1 . $itemsMenu . $cierreCabecera;
}

function fcse(int $niv = 0, int $conj = 0): string
{
    $fin = '
</div>
</div>
</div>
</main>
<footer class="footer">
  <div class="footer__columnas">
    <div class="footer__links">
      <h4 class="footer__subtitulo">Enlaces directos</h4>
      <a href="https://www.azc.uam.mx/rectoria">Rectoría de Unidad</a>
      <a href="https://www.azc.uam.mx/secretaria">Secretaría de Unidad</a>
      <a href="https://www.azc.uam.mx/coord-academica-unidad">Coordinación Académica de Unidad</a>
      <a href="https://www.azc.uam.mx/oficina-comunicacion/identidad">Imagen Institucional</a>
      <a href="https://www.azc.uam.mx/docs/proteccioncivil/PlanoPuntosReunionUAMA.pdf" target="_blank" rel="noopener noreferrer">Mapa de la Unidad</a>
      <a href="https://www.transparencia.uam.mx/" target="_blank" rel="noopener noreferrer">Transparencia</a>
      <a href="https://www.azc.uam.mx/transparencia" target="_self">Transparencia UAM-A</a>
      <a href="https://transparencia.uam.mx/contraloriasocial/" target="_blank" rel="noopener noreferrer">Contraloría Social</a>
      <a href="https://www.azc.uam.mx/proteccion-civil">Protección Civil</a>
    </div>
    <div class="footer__ubicacion">
      <div class="footer__ubicacion-info">
        <h4 class="footer__subtitulo">Contáctanos</h4>
        <p>Av. San Pablo No. 420 Col. Nueva el Rosario C.P. 02128<br>Alcaldía Azcapotzalco, CDMX</p>
        <p><a href="mailto:ccse@azc.uam.mx">ccse@azc.uam.mx</a></p>
        <p><a href="tel:(52) 55-5318-9307">Tel (52) 55-5318-9307</a></p>
        <p><a href="tel:(52) 55-5318-9288">Tel (52) 55-5318-9288</a></p>
        <p><a href="tel:(52) 55-5318-9291">Tel (52) 55-5318-9291</a></p>
        <p><a href="tel:(52) 55-5318-9293">Tel (52) 55-5318-9293</a></p>
        <p><a href="tel:(52) 55-5318-9289">Tel (52) 55-5318-9289</a></p>
      </div>
    </div>
    <div class="footer__links-unidades">
      <div class="footer__links-unidades-lista">
        <h4 class="footer__subtitulo">Unidades</h4>
        <a class="uni__rec" href="https://www.uam.mx/" title="Rectoría General" target="_blank" rel="noopener noreferrer">Rectoría General</a>
        <a class="uni__azc" href="https://www.azc.uam.mx/" title="Azcapotzalco" target="_blank" rel="noopener noreferrer">Azcapotzalco</a>
        <a class="uni__cua" href="https://www.cua.uam.mx/" title="Cuajimalpa" target="_blank" rel="noopener noreferrer">Cuajimalpa</a>
        <a class="uni__izt" href="https://www.izt.uam.mx/" title="Iztapalapa" target="_blank" rel="noopener noreferrer">Iztapalapa</a>
        <a class="uni__ler" href="https://www.ler.uam.mx/" title="Lerma" target="_blank" rel="noopener noreferrer">Lerma</a>
        <a class="uni__xoc" href="https://www.xoc.uam.mx/" title="Xochimilco" target="_blank" rel="noopener noreferrer">Xochimilco</a>
      </div>
      <div class="footer__redes">
        <div class="redes__icon crece-2"><a href="https://www.facebook.com/pages/UAM-AZCAPOTZALCO-COMUNICACI%C3%93N/528079990608175" target="_blank" rel="noopener noreferrer"><img src="https://www.azc.uam.mx/imgs/icons/facebook.png" width="100%" alt="" title="Facebook"></a></div>
        <div class="redes__icon crece-2"><a href="https://www.instagram.com/uamazcapotzalco" target="_blank" rel="noopener noreferrer"><img src="https://www.azc.uam.mx/imgs/icons/instagram.png" width="100%" alt="" title="Instagram"></a></div>
        <div class="redes__icon crece-2"><a href="https://x.com/UAMAzcOficial" target="_blank" rel="noopener noreferrer"><img src="https://www.azc.uam.mx/imgs/icons/x.png" width="100%" alt="" title="X"></a></div>
        <div class="redes__icon crece-2"><a href="https://www.tiktok.com/@uamazcapotzalco?_t=ZM-8uldYgWsVMb&amp;_r=1" target="_blank" rel="noopener noreferrer"><img src="https://www.azc.uam.mx/imgs/icons/tiktok.png" width="100%" alt="" title="Tiktok"></a></div>
        <div class="redes__icon crece-2"><a href="https://www.youtube.com/channel/UCs4r96F96HJPxgBIm6n2Y5w" target="_blank" rel="noopener noreferrer"><img src="https://www.azc.uam.mx/imgs/icons/youtube.png" width="100%" alt="" title="Youtube"></a></div>
        <div class="redes__icon crece-2"><a href="https://www.linkedin.com/company/uam-azcapotzalco/" target="_blank" rel="noopener noreferrer"><img src="https://www.azc.uam.mx/imgs/icons/linkedin.png" width="100%" alt="" title="LinkedIn"></a></div>
        <div class="redes__icon crece-2"><a href="https://letterboxd.com/UamAzcapotzalco/" target="_blank" rel="noopener noreferrer"><img src="https://www.azc.uam.mx/imgs/icons/letterbox.png" width="100%" alt="" title="Letterbox"></a></div>
      </div>
    </div>
  </div>
  <div class="footer__logos">
    <div class="footer__logos-item footer__logo-buzon crece-1"><a href="https://www.azc.uam.mx/buzon" title="Buzón UAM-A" target="_self"><img src="https://www.azc.uam.mx/imgs/logos/buzon.png" alt=""></a></div>
    <div class="footer__logos-item footer__logo-radio crece-1"><a href="https://uamradio.uam.mx/" title="https://uamradio.uam.mx/" target="_blank" rel="noopener noreferrer"><img src="https://www.azc.uam.mx/imgs/icons/new/uamradio.png" alt=""></a></div>
    <div class="footer__logos-item crece-1"><a href="https://www.fundacionuam.org/" title="https://www.fundacionuam.org/" target="_blank" rel="noopener noreferrer"><img src="https://www.azc.uam.mx/imgs/icons/new/fundacion.png" alt=""></a></div>
  </div>
  <div class="footer__copy"> &copy; Copyright ' . date('Y') . ' Universidad Autónoma Metropolitana, Unidad Azcapotzalco </div>
</footer>
<div class="icono-ia">
  <a href="https://chatgpt.com/g/g-6835f08d836c8191beb76a41c9549000-uam-azcapotzalco" target="_blank" rel="noopener noreferrer">
    <img src="https://www.azc.uam.mx/imgs/icons/new/ia.png" alt="IA UAM">
  </a>
</div>
<script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL" crossorigin="anonymous"></script>
<script src="https://code.jquery.com/jquery-4.0.0.js" integrity="sha256-9fsHeVnKBvqh3FB2HYu7g2xseAZ5MlN6Kz/qnkASV8U=" crossorigin="anonymous"></script>';
    if ($conj === 0) {
        $fin .= "\n</body>\n</html>";
    }
    return $fin;
}