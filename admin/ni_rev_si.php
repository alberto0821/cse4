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
            in_array(strtolower($rutaLimpia), ['ni.php', 'ni_rev.php', 'ni_rev_si.php'], true)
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

$matri = trim((string)($_POST['matricula'] ?? ''));
if (!preg_match('/^\d{6,12}$/', $matri)) {
    $renderizarAviso('La matr&iacute;cula proporcionada no es v&aacute;lida.');
}

$tipo  = filter_input(INPUT_POST, 'tipo', FILTER_VALIDATE_INT);
$nivel = filter_input(INPUT_POST, 'nivel', FILTER_VALIDATE_INT);
$div   = filter_input(INPUT_POST, 'division', FILTER_VALIDATE_INT);
$car   = filter_input(INPUT_POST, 'carrera', FILTER_VALIDATE_INT);

if ($tipo === false || $tipo === null || $nivel === false || $nivel === null || $div === false || $div === null || $car === false || $car === null) {
    $renderizarAviso('Los datos acad&eacute;micos recibidos no son v&aacute;lidos.');
}

$nssRaw = trim((string)($_POST['nss'] ?? ''));
$nss    = preg_match('/^\d{1,15}$/', $nssRaw) ? $nssRaw : '0';

$exti = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', (string)($_POST['exti'] ?? '')) ?? '');
$extp = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', (string)($_POST['extp'] ?? '')) ?? '');

$limpiarTexto = static function (string $valor, int $maxLen = 120): string {
    $limpio = preg_replace('/[\x00-\x1F\x7F]/u', '', trim($valor)) ?? '';
    return mb_substr($limpio, 0, $maxLen, 'UTF-8');
};

$nom       = $limpiarTexto((string)($_POST['nombres'] ?? ''), 100);
$pat       = $limpiarTexto((string)($_POST['paterno'] ?? ''), 100);
$mat       = $limpiarTexto((string)($_POST['materno'] ?? ''), 100);
$apellidos = $limpiarTexto((string)($_POST['apellidos'] ?? trim($pat . ' ' . $mat)), 200);

if ($nom === '') {
    $renderizarAviso('El nombre del alumno es obligatorio.');
}

$correoRaw = trim((string)($_POST['correo'] ?? ''));
// Evitar Email Header Injection
if ($correoRaw === '' || preg_match('/[\r\n]/', $correoRaw) || filter_var($correoRaw, FILTER_VALIDATE_EMAIL) === false) {
    $renderizarAviso('El correo electr&oacute;nico del alumno no es v&aacute;lido.');
}

// Helper para borrar archivos únicamente dentro de las carpetas permitidas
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

// 6. Operaciones atómicas en BD con consultas preparadas
require_once __DIR__ . "/../conex/cnnServEsc.php";

$conectID         = null;
$stmt             = null;
$errorBD          = false;
$yaRegistrada     = false;
$sinPendiente     = false;
$transaccionActiva = false;
$fecha            = date('Y-m-d H:i:s');

try {
    $conectID = crearConexionEsc();
    if (!($conectID instanceof mysqli)) {
        throw new RuntimeException('No se pudo establecer conexión con la base de datos.');
    }

    mysqli_set_charset($conectID, 'utf8mb4');
    mysqli_begin_transaction($conectID);
    $transaccionActiva = true;

    // 6.1 Verificar si ya existe registro en cred_imp_reg
    $stmt = mysqli_prepare($conectID, "SELECT 1 FROM cred_imp_reg WHERE matricula = ? LIMIT 1 FOR UPDATE");
    mysqli_stmt_bind_param($stmt, "s", $matri);
    mysqli_stmt_execute($stmt);
    $resCred = mysqli_stmt_get_result($stmt);
    if (mysqli_fetch_assoc($resCred)) {
        $yaRegistrada = true;
    }
    mysqli_free_result($resCred);
    mysqli_stmt_close($stmt);
    $stmt = null;

    if ($yaRegistrada) {
        mysqli_rollback($conectID);
        $transaccionActiva = false;
    } else {
        // 6.2 Verificar que el registro en alumno_nix siga pendiente de revisión (band_envio = 1)
        $stmt = mysqli_prepare($conectID, "SELECT 1 FROM alumno_nix WHERE matricula = ? AND band_envio = 1 LIMIT 1 FOR UPDATE");
        mysqli_stmt_bind_param($stmt, "s", $matri);
        mysqli_stmt_execute($stmt);
        $resAlu = mysqli_stmt_get_result($stmt);
        if (!mysqli_fetch_assoc($resAlu)) {
            $sinPendiente = true;
        }
        mysqli_free_result($resAlu);
        mysqli_stmt_close($stmt);
        $stmt = null;

        if ($sinPendiente) {
            mysqli_rollback($conectID);
            $transaccionActiva = false;
        } else {
            // 6.3 Actualizar o insertar NSS si se recibió uno distinto de 0
            if ($nss !== '0') {
                $stmt = mysqli_prepare($conectID, "SELECT 1 FROM nss WHERE num = ? LIMIT 1");
                mysqli_stmt_bind_param($stmt, "s", $matri);
                mysqli_stmt_execute($stmt);
                $resNss    = mysqli_stmt_get_result($stmt);
                $existeNss = (bool)mysqli_fetch_assoc($resNss);
                mysqli_free_result($resNss);
                mysqli_stmt_close($stmt);
                $stmt = null;

                if ($existeNss) {
                    $stmt = mysqli_prepare($conectID, "UPDATE nss SET nss = ?, fech_reg_upd = ? WHERE num = ?");
                    mysqli_stmt_bind_param($stmt, "sss", $nss, $fecha, $matri);
                } else {
                    $stmt = mysqli_prepare($conectID, "INSERT INTO nss (num, nss, fech_reg_upd) VALUES (?, ?, ?)");
                    mysqli_stmt_bind_param($stmt, "sss", $matri, $nss, $fecha);
                }
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
                $stmt = null;
            }

            // 6.4 Insertar autorización de impresión de credencial
            $sqlIns = "INSERT INTO cred_imp_reg 
                       (matricula, usuario, nombre, ap_pat, ap_mat, tipo, divi, nivel, plan, band_imp, impresion, fecha_reg, fecha_act) 
                       VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1, 0, ?, ?)";
            $stmt = mysqli_prepare($conectID, $sqlIns);
            mysqli_stmt_bind_param(
                $stmt,
                "sisssiiiiss",
                $matri,
                $eco,
                $nom,
                $pat,
                $mat,
                $tipo,
                $div,
                $nivel,
                $car,
                $fecha,
                $fecha
            );
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            $stmt = null;

            // 6.5 Marcar trámite como revisado y aceptado en alumno_nix
            $sqlUpd = "UPDATE alumno_nix SET band_envio = 2, band_rev = 1, reg_rev = ?, usu_rev = ? WHERE matricula = ? AND band_envio = 1";
            $stmt   = mysqli_prepare($conectID, $sqlUpd);
            mysqli_stmt_bind_param($stmt, "sis", $fecha, $eco, $matri);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            $stmt = null;

            mysqli_commit($conectID);
            $transaccionActiva = false;
        }
    }
} catch (Throwable $e) {
    if ($transaccionActiva && $conectID instanceof mysqli) {
        try {
            mysqli_rollback($conectID);
        } catch (Throwable) {
        }
    }
    error_log('Error SQL en ni_rev_si.php: ' . $e->getMessage());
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

if ($yaRegistrada) {
    $renderizarAviso('El alumno ya cuenta con un registro de impresi&oacute;n de credencial, favor de revisar.');
}

if ($sinPendiente) {
    $renderizarAviso('El registro del alumno ya fue procesado anteriormente o no tiene env&iacute;o pendiente.');
}

// 7. Eliminar archivos temporales de identificación y pago tras confirmar la transacción
$eliminarArchivoSeguro(__DIR__ . '/Identificacion', $matri, $exti);
$eliminarArchivoSeguro(__DIR__ . '/Pagos', $matri, $extp);

// 8. Envío de correo de notificación con PHPMailer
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

$subject           = "Trámite de credencial nuevo ingreso - " . $matri;
$nombreCompletoEsc = $esc(trim($nom . ' ' . $apellidos));

$cadini = "<a href=\"https://www.azc.uam.mx/\"><img src=\"cid:imagen_cid\" alt=\"UAM Azcapotzalco\"></a><div>&nbsp;</div><div><h5>Estimad@: " . $nombreCompletoEsc . "</h5></div><div>&nbsp;</div><div>Esperando te encuentres bien, el motivo del mensaje es brindarte informaci&oacute;n sobre tu tr&aacute;mite de credencial de nuevo ingreso:</div>";
$cadcal = "<div>&nbsp;</div><div>&iexcl;&iexcl;&iexcl;Felicidades tus documentos fueron aceptados!!!, te invito a solicitar tu cita para entrega de credencial, por favor sigue los siguientes pasos:<div>&nbsp;</div><ol><li>Ingresa a la siguiente liga con tus datos personales:</li><div>&nbsp;</div><a href=\"https://cse2.azc.uam.mx/credni/\">Solicitud de cita</a><div>&nbsp;</div><li>Una vez ingresado, da clic en el <strong>bot&oacute;n de solicitar cita</strong>, la solicitud de cita se te otorgar&aacute; el siguiente d&iacute;a y horario h&aacute;bil disponible, para lo cual, el d&iacute;a que te presentes a tu cita deber&aacute;s traer tu solicitud impresa y una identificaci&oacute;n oficial vigente; en caso de no poder asistir el d&iacute;a de tu cita, favor de presentarte cualquier otro d&iacute;a h&aacute;bil, igualmente con tu identificaci&oacute;n oficial y la solicitud impresa, no importando que esta &uacute;ltima tenga una fecha anterior.<div>&nbsp;</div></li><li>Para revisar los d&iacute;as h&aacute;biles te invito a consultar el siguiente calendario:</li><div>&nbsp;</div><a href=\"https://www.uam.mx/calendario/index.html\">Calendario Escolar</a><div>&nbsp;</div></ol><div>&nbsp;</div><div>Para mayor informaci&oacute;n te invito a que visites las siguientes ligas:<div>&nbsp;</div><a href=\"https://cse.azc.uam.mx/ni\">Informaci&oacute;n importante para alumnos de nuevo ingreso</a></div><div>&nbsp;</div><a href=\"https://www.google.com/maps/place/Universidad+Aut%C3%B3noma+Metropolitana+Azcapotzalco/@19.5042263,-99.1868814,17z\">¿C&oacute;mo llegar a la UAM Azcapotzalco?</a><div>&nbsp;</div><a href=\"https://www.azc.uam.mx/docs/proteccioncivil/PlanoPuntosReunionUAMA.pdf\">Mapa de la UAM Azcapotzalco</a><div>&nbsp;</div><a href=\"https://www.azc.uam.mx/guia-pantera\">Gu&iacute;a Pantera &iexcl;Conoce tu Casa Abierta al Tiempo!</a><div>&nbsp;</div>";
$cadfin = "<div>&nbsp;</div>Cualquier duda o aclaraci&oacute;n puedes enviarnos un correo electr&oacute;nico con tu matr&iacute;cula, nombre completo, unidad, divisi&oacute;n y plan de estudios (licenciatura o posgrado) a:<div>&nbsp;</div><a href=\"mailto:credencial.cse@azc.uam.mx\">credencial.cse@azc.uam.mx</a><div>&nbsp;</div><div>&nbsp;</div><div align=\"center\">Atentamente</div><div>&nbsp;</div><div align=\"center\">Universidad Aut&oacute;noma Metropolitana - Unidad Azcapotzalco</div><div align=\"center\">Coordinaci&oacute;n de Sistemas Escolares</div><div align=\"center\">Secci&oacute;n de An&aacute;lisis y Programaci&oacute;n Escolar</div><div>&nbsp;</div>";
$mensaje = $cadini . $cadcal . $cadfin;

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

    $renderizarAviso('Tr&aacute;mite aceptado y correo enviado correctamente.');
} catch (Exception $e) {
    error_log('Error PHPMailer en ni_rev_si.php (matrícula ' . $matri . '): ' . $mail->ErrorInfo);
    $renderizarAviso('El tr&aacute;mite fue aceptado en el sistema, pero el correo de notificaci&oacute;n no pudo ser enviado.');
}