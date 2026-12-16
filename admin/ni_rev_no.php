<?php
declare(strict_types=1);

// 1. Cargar librería ANTES de iniciar sesión para usar el mismo nombre de cookie (__Host-CSESESSID / CSESESSID)
require_once __DIR__ . "/../conex/lib.php";

iniciar_sesion_segura();
$cspNonce = obtener_csp_nonce();
enviar_cabeceras_seguridad($cspNonce);

function redirigirSalida(): never
{
    if (!headers_sent()) {
        header('Location: ../conex/salir.php', true, 303);
    }
    exit();
}

// 2. Verificar sesión autenticada y consistencia de huella (IP y User-Agent)
$uaActual = hash('sha256', (string)($_SERVER['HTTP_USER_AGENT'] ?? ''));
if (
    ($_SESSION['Usuario'] ?? '') !== 'sesion iniciada' ||
    empty($_SESSION['Economico']) ||
    ($_SESSION['IP'] ?? '') !== ($_SERVER['REMOTE_ADDR'] ?? '') ||
    !hash_equals((string)($_SESSION['UA'] ?? ''), $uaActual)
) {
    redirigirSalida();
}

// 3. Verificar permisos activos en $_SESSION['MenuOpciones'] y construir menú
$tienePermiso = false;
$menuAgrupado = [];

if (!empty($_SESSION['MenuOpciones']) && is_array($_SESSION['MenuOpciones'])) {
    foreach ($_SESSION['MenuOpciones'] as $opcion) {
        if (!is_array($opcion)) {
            continue;
        }
        $urlOpcion  = trim((string)($opcion['url'] ?? ''));
        $rutaLimpia = basename((string)parse_url($urlOpcion, PHP_URL_PATH));

        if (
            $rutaLimpia !== '' &&
            in_array(strtolower($rutaLimpia), ['ni.php', 'ni_rev.php', 'ni_rev_no.php'], true)
        ) {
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

        $menuAgrupado[$secId]['items'][] = [
            'nombre' => (string)($opcion['nombre_opcion'] ?? ''),
            'url'    => esUrlSegura($urlOpcion) ? $urlOpcion : '#',
            'icono'  => (string)($opcion['icono'] ?? ''),
        ];
    }
}

if (!$tienePermiso) {
    redirigirSalida();
}

$esc          = static fn(string $texto): string => htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$csrfTokenRaw = (string)($_SESSION['csrf_token'] ?? '');

$renderizarAviso = static function (string $mensajeHtml, string $tituloHtml = 'Aviso') use ($csrfTokenRaw, $menuAgrupado, $cspNonce): never {
    echo pcse(1, 1, $csrfTokenRaw, $menuAgrupado, $cspNonce);
    ?>
<div class="contenido-int">
<div class="row justify-content-center" align="center">
<div class="subtitulo-rojo"><?= $tituloHtml ?></div>
  <div>&nbsp;</div>
  <div class="h4"><?= $mensajeHtml ?></div>
  <div>&nbsp;</div>
  <div>
    <a class="w-25 btn-solid theme-primary" role="button" href="ni.php">Regresar</a>
  </div>
  <div>&nbsp;</div>
</div></div>
<?php
    echo fcse(1, 0);
    exit();
};

// 4. Validar método POST y token CSRF
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Location: ni.php', true, 303);
    exit();
}

$csrfPost = is_string($_POST['csrf_token'] ?? null) ? $_POST['csrf_token'] : null;
if (!verificar_csrf_token($csrfPost)) {
    redirigirSalida();
}

// 5. Validar y sanear entradas POST
$eco = (int)($_SESSION['Economico'] ?? 0);
if ($eco <= 0) {
    redirigirSalida();
}

$matri = trim((string)($_POST['matricula'] ?? ($_POST['mat'] ?? '')));
if (!preg_match('/^\d{6,12}$/', $matri)) {
    $renderizarAviso('La matr&iacute;cula proporcionada no es v&aacute;lida.');
}

$exti = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', (string)($_POST['exti'] ?? '')) ?? '');
$extp = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', (string)($_POST['extp'] ?? '')) ?? '');

$limpiarTexto = static function (string $valor, int $maxLen = 250): string {
    $limpio = preg_replace('/[\x00-\x1F\x7F]/u', '', trim($valor)) ?? '';
    return mb_substr($limpio, 0, $maxLen, 'UTF-8');
};

$nombres   = $limpiarTexto((string)($_POST['nombres'] ?? ''), 100);
$apellidos = $limpiarTexto((string)($_POST['apellidos'] ?? ''), 200);
$iiden     = $limpiarTexto((string)($_POST['iiden'] ?? ''), 250);
$ipago     = $limpiarTexto((string)($_POST['ipago'] ?? ''), 250);
$viden     = isset($_POST['viden']);
$vpago     = isset($_POST['vpago']);

if (!$viden && !$vpago && $iiden === '' && $ipago === '') {
    $renderizarAviso('Debe seleccionar al menos un motivo de rechazo o capturar una observaci&oacute;n.');
}

$correoRaw = trim((string)($_POST['correo'] ?? ''));
if ($correoRaw === '' || preg_match('/[\r\n]/', $correoRaw) || filter_var($correoRaw, FILTER_VALIDATE_EMAIL) === false) {
    $renderizarAviso('El correo electr&oacute;nico del alumno no es v&aacute;lido.');
}

$eliminarArchivoSeguro = static function (string $directorioBase, string $matricula, string $ext): void {
    $extensionesPermitidas = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    if ($matricula === '' || !in_array($ext, $extensionesPermitidas, true)) {
        return;
    }

    $baseReal = realpath($directorioBase);
    if ($baseReal === false) {
        return;
    }

    $rutaObjetivo = $baseReal . DIRECTORY_SEPARATOR . $matricula . '.' . $ext;
    $archivoReal  = realpath($rutaObjetivo);

    if (
        $archivoReal !== false &&
        str_starts_with($archivoReal, $baseReal . DIRECTORY_SEPARATOR) &&
        is_file($archivoReal)
    ) {
        @unlink($archivoReal);
    }
};

// 6. Operaciones en BD con consultas preparadas y bloqueo de fila
require_once __DIR__ . "/../conex/cnnServEsc.php";

$conectID          = null;
$stmt              = null;
$errorBD           = false;
$sinRegistros      = false;
$transaccionActiva = false;

try {
    $conectID = crearConexionEsc();
    if (!($conectID instanceof mysqli)) {
        throw new RuntimeException('No se pudo establecer conexión con la base de datos.');
    }

    mysqli_set_charset($conectID, 'utf8mb4');
    mysqli_begin_transaction($conectID);
    $transaccionActiva = true;

    $stmt = mysqli_prepare($conectID, "SELECT nombre, ap_pat, ap_mat, exti, extp FROM alumno_nix WHERE matricula = ? AND band_envio = 1 LIMIT 1 FOR UPDATE");
    mysqli_stmt_bind_param($stmt, "s", $matri);
    mysqli_stmt_execute($stmt);
    $resAlu   = mysqli_stmt_get_result($stmt);
    $datosAlu = mysqli_fetch_assoc($resAlu);
    mysqli_free_result($resAlu);
    mysqli_stmt_close($stmt);
    $stmt = null;

    if (!$datosAlu) {
        $sinRegistros = true;
        mysqli_rollback($conectID);
        $transaccionActiva = false;
    } else {
        if ($nombres === '') {
            $nombres = trim((string)($datosAlu['nombre'] ?? ''));
        }
        if ($apellidos === '') {
            $apellidos = trim((string)($datosAlu['ap_pat'] ?? '') . ' ' . (string)($datosAlu['ap_mat'] ?? ''));
        }
        if ($exti === '') {
            $exti = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', (string)($datosAlu['exti'] ?? '')) ?? '');
        }
        if ($extp === '') {
            $extp = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', (string)($datosAlu['extp'] ?? '')) ?? '');
        }

        $sqlUpd = "UPDATE alumno_nix SET band_envio = NULL, reg_envio = NULL, exti = NULL, extp = NULL WHERE matricula = ? AND band_envio = 1";
        $stmt   = mysqli_prepare($conectID, $sqlUpd);
        mysqli_stmt_bind_param($stmt, "s", $matri);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        $stmt = null;

        mysqli_commit($conectID);
        $transaccionActiva = false;
    }
} catch (Throwable $e) {
    if ($transaccionActiva && $conectID instanceof mysqli) {
        try {
            mysqli_rollback($conectID);
        } catch (Throwable) {
        }
    }
    error_log('Error SQL en ni_rev_no.php: ' . $e->getMessage());
    $errorBD = true;
} finally {
    if ($stmt instanceof mysqli_stmt) {
        mysqli_stmt_close($stmt);
    }
    if ($conectID instanceof mysqli) {
        mysqli_close($conectID);
    }
}

if ($errorBD) {
    header('Location: ../conex/err_reg.php?ErrCode=100&Tipo=1&Pag=' . rawurlencode('../admin/ni.php'), true, 303);
    exit();
}

if ($sinRegistros) {
    header('Location: ../conex/err_reg.php?ErrCode=101&Tipo=1&Pag=' . rawurlencode('../admin/ni.php'), true, 303);
    exit();
}

// 7. Eliminar archivos rechazados de forma segura tras confirmar el UPDATE
$eliminarArchivoSeguro(__DIR__ . '/Identificacion', $matri, $exti);
$eliminarArchivoSeguro(__DIR__ . '/Pagos', $matri, $extp);

// 8. Construir y enviar correo con datos escapados
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . "/../PHPMailer/src/PHPMailer.php";
require_once __DIR__ . "/../PHPMailer/src/SMTP.php";
require_once __DIR__ . "/../PHPMailer/src/Exception.php";

$dirEmailEm  = "credencial.cse@azc.uam.mx";
$nomEmisor   = "UAM Azcapotzalco - CSE - Sección Análisis y Programación Escolar";
$DirEmailCC  = "credencial.cse@azc.uam.mx";
$DirEmailCC3 = match ($eco) {
    16504   => "gmi@azc.uam.mx",
    16639   => "mdcgr@azc.uam.mx",
    37112   => "gnv@azc.uam.mx",
    27479   => "mcre@azc.uam.mx",
    default => "credencial.cse@azc.uam.mx",
};

$subject = "Trámite de credencial nuevo ingreso - " . $matri;

$cadiden  = $viden
    ? "<div>&nbsp;</div><div><ul><li>La identificaci&oacute;n que enviaste no re&uacute;ne los requisitos indicados; por tal motivo, te solicitamos subirla nuevamente.</li></ul></div>"
    : "";
$cadiden2 = ($iiden !== '')
    ? "<div>&nbsp;</div><div>Las observaciones particulares sobre la identificaci&oacute;n son las siguientes:<div>&nbsp;</div><div>&quot;" . $esc($iiden) . "&quot;</div></div>"
    : "";

$cadpago  = $vpago
    ? "<div>&nbsp;</div><div><ul><li>El comprobante que enviaste no re&uacute;ne los requisitos indicados; por tal motivo, te solicitamos subirlo nuevamente.</li></ul></div>"
    : "";
$cadpago2 = ($ipago !== '')
    ? "<div>&nbsp;</div><div>Las observaciones particulares sobre el comprobante son las siguientes:<div>&nbsp;</div><div>&quot;" . $esc($ipago) . "&quot;</div></div>"
    : "";

$nombreCompletoEsc = $esc(trim($nombres . ' ' . $apellidos));

$cadini  = "<a href=\"https://www.azc.uam.mx/\"><img src=\"cid:imagen_cid\" alt=\"UAM Azcapotzalco\"></a><div>&nbsp;</div><div><h5>Estimad@: " . $nombreCompletoEsc . "</h5></div><div>&nbsp;</div><div>Esperando te encuentres bien, el motivo del mensaje es brindarte informaci&oacute;n sobre tu tr&aacute;mite de credencial de nuevo ingreso:</div>";
$cadfin  = "<div>&nbsp;</div><div>&nbsp;</div><div>Te invitamos a volver a subir tu informaci&oacute;n:<div>&nbsp;</div><a href=\"https://cse2.azc.uam.mx/credni/\">Da clic aqu&iacute; para volver a subir tu informaci&oacute;n.</a></div><div>&nbsp;</div><div>&nbsp;</div>Cualquier duda o aclaraci&oacute;n puedes enviarnos un correo electr&oacute;nico con tu matr&iacute;cula, nombre completo, unidad, divisi&oacute;n y plan de estudios (licenciatura o posgrado) a:<div>&nbsp;</div><a href=\"mailto:credencial.cse@azc.uam.mx\">credencial.cse@azc.uam.mx</a><div>&nbsp;</div><div>&nbsp;</div><div align=\"center\">Atentamente</div><div>&nbsp;</div><div align=\"center\">Universidad Aut&oacute;noma Metropolitana - Unidad Azcapotzalco</div><div align=\"center\">Coordinaci&oacute;n de Sistemas Escolares</div><div align=\"center\">Secci&oacute;n de An&aacute;lisis y Programaci&oacute;n Escolar</div><div>&nbsp;</div>";
$mensaje = $cadini . $cadiden . $cadiden2 . $cadpago . $cadpago2 . $cadfin;

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host     = 'smtp.azc.uam.mx';
    $mail->SMTPAuth = false;
    $mail->Port     = 25;
    $mail->CharSet  = 'UTF-8';
    $mail->Encoding = 'base64';

    $mail->setFrom($dirEmailEm, $nomEmisor);
    $mail->addAddress($correoRaw);
    $mail->addCC($DirEmailCC);
    if (strcasecmp($DirEmailCC3, $DirEmailCC) !== 0) {
        $mail->addCC($DirEmailCC3);
    }

    $rutaLogo = __DIR__ . '/../imgs/logos/uamcse.png';
    if (is_file($rutaLogo)) {
        $mail->addEmbeddedImage($rutaLogo, 'imagen_cid');
    }

    $mail->isHTML(true);
    $mail->Subject = $subject;
    $mail->Body    = $mensaje;
    $mail->send();

    $renderizarAviso('Tr&aacute;mite rechazado y correo enviado correctamente.');
} catch (Exception $e) {
    error_log('Error PHPMailer en ni_rev_no.php (matrícula ' . $matri . '): ' . $mail->ErrorInfo);
    $renderizarAviso('El rechazo fue registrado en el sistema, pero el correo de notificaci&oacute;n no pudo ser enviado.');
}