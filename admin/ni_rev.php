<?php
declare(strict_types=1);

$esPeticionAjax = strtolower((string)($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '')) === 'xmlhttprequest';

if ($esPeticionAjax) {
    ob_start();
    register_shutdown_function(static function (): void {
        $error = error_get_last();
        if ($error !== null && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR], true)) {
            if (ob_get_level() > 0) {
                ob_end_clean();
            }
            if (!headers_sent()) {
                http_response_code(500);
                header('Content-Type: application/json; charset=UTF-8');
            }
            error_log(sprintf('Fatal Error AJAX en ni_rev.php: %s en %s:%d', $error['message'], $error['file'], $error['line']));
            echo json_encode([
                'ok'      => false,
                'tipo'    => 'danger',
                'mensaje' => 'Error interno PHP (' . basename($error['file']) . ' línea ' . $error['line'] . '): ' . $error['message'],
            ], JSON_UNESCAPED_UNICODE);
        }
    });
}

// 1. Cargar librería ANTES de iniciar sesión para usar el mismo nombre de cookie (__Host-CSESESSID / CSESESSID)
require_once __DIR__ . "/../conex/lib.php";

iniciar_sesion_segura();
$cspNonce = obtener_csp_nonce();
enviar_cabeceras_seguridad($cspNonce);

// 2. Verificar sesión autenticada, consistencia de huella y permisos de menú
$sesionInfo = verificar_sesion_cse(1, ['ni.php', 'ni_rev.php'], !$esPeticionAjax);
if (!$sesionInfo['valida']) {
    if ($esPeticionAjax) {
        if (ob_get_level() > 0) {
            ob_end_clean();
        }
        header('Content-Type: application/json; charset=UTF-8');
        http_response_code(401);
        echo json_encode([
            'ok'          => false,
            'tipo'        => 'warning',
            'mensaje'     => 'Tu sesión expiró. Redirigiendo al inicio...',
            'redirectUrl' => '../conex/salir.php',
        ], JSON_UNESCAPED_UNICODE);
        exit();
    }
    redirigir_salida_cse(1);
}
$menuAgrupado = $sesionInfo['menu'];

$esc             = static fn(string $texto): string => htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$csrfTokenRaw    = (string)($_SESSION['csrf_token'] ?? '');
$csrfTokenSeguro = $esc($csrfTokenRaw);
$nonceSeguro     = $esc($cspNonce);

/**
 * Responde en JSON cuando la solicitud proviene de fetch/AJAX.
 */
$responderJson = static function (
    int $statusCode,
    bool $ok,
    string $tipoAlerta,
    string $mensaje,
    string $redirectUrl = ''
): never {
    if (ob_get_level() > 0) {
        ob_end_clean();
    }
    if (!headers_sent()) {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=UTF-8');
    }
    echo json_encode([
        'ok'          => $ok,
        'tipo'        => $tipoAlerta,
        'mensaje'     => $mensaje,
        'redirectUrl' => $redirectUrl,
    ], JSON_UNESCAPED_UNICODE);
    exit();
};

/**
 * Renderiza pantallas estándar de aviso respetando intactas las clases Bootstrap 6.
 */
$renderizarAviso = static function (
    string $mensajeHtml,
    string $tituloHtml = 'Aviso',
    bool $ok = false,
    string $tipoAlerta = 'danger'
) use ($csrfTokenRaw, $menuAgrupado, $cspNonce, $esPeticionAjax, $responderJson): never {
    if ($esPeticionAjax) {
        $mensajePlano = html_entity_decode(strip_tags($mensajeHtml), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $responderJson($ok ? 200 : 400, $ok, $tipoAlerta, $mensajePlano);
    }

    echo pcse(1, 1, $csrfTokenRaw, $menuAgrupado, $cspNonce);
    ?>
<div class="contenido-int">
<div class="row justify-content-center" align="center">
<div class="subtitulo-rojo"><?= $tituloHtml ?></div>
  <div>&nbsp;</div>
  <h4><?= $mensajeHtml ?></h4>
  <div>&nbsp;</div>
  <div class="row" align="center">
    <a class="w-25 btn-solid theme-primary" role="button" href="ni.php">Regresar</a>
  </div>
  <div>&nbsp;</div>
	</div></div>
<?php
    echo fcse(1, 0);
    exit();
};

/**
 * Helper para sanitizar nombres de archivo, validar extensión permitida y comprobar existencia física
 * dentro del directorio esperado (previene Path Traversal).
 */
$resolverArchivoSeguro = static function (string $directorioBase, string $matricula, string $ext): string {
    $matLimpia = preg_replace('/[^a-zA-Z0-9_-]/', '', $matricula) ?? '';
    $extLimpia = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $ext) ?? '');
    $extensionesPermitidas = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

    if ($matLimpia === '' || !in_array($extLimpia, $extensionesPermitidas, true)) {
        return '';
    }

    $nombreArchivo = $matLimpia . '.' . $extLimpia;
    $baseReal      = realpath($directorioBase);
    $archivoReal   = ($baseReal !== false) ? realpath($baseReal . DIRECTORY_SEPARATOR . $nombreArchivo) : false;

    if (
        $baseReal === false ||
        $archivoReal === false ||
        !str_starts_with($archivoReal, $baseReal . DIRECTORY_SEPARATOR) ||
        !is_file($archivoReal)
    ) {
        return '';
    }

    return $nombreArchivo;
};

/**
 * Helper para eliminar archivos temporales de forma segura dentro de carpetas permitidas.
 */
$eliminarArchivoSeguro = static function (string $directorioBase, string $matricula, string $ext) use ($resolverArchivoSeguro): void {
    $archivoSeguro = $resolverArchivoSeguro($directorioBase, $matricula, $ext);
    if ($archivoSeguro !== '') {
        $baseReal = realpath($directorioBase);
        if ($baseReal !== false) {
            @unlink($baseReal . DIRECTORY_SEPARATOR . $archivoSeguro);
        }
    }
};

// 3. Validar método POST, origen y token CSRF
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    if ($esPeticionAjax) {
        $responderJson(405, false, 'danger', 'Método no permitido.');
    }
    header('Location: ni.php', true, 303);
    exit();
}

if (!verificar_origen_peticion()) {
    if ($esPeticionAjax) {
        $responderJson(403, false, 'danger', 'Origen de petición no autorizado.', '../conex/salir.php');
    }
    redirigir_salida_cse(1);
}

$csrfPost = is_string($_POST['csrf_token'] ?? null) ? $_POST['csrf_token'] : null;
if (!verificar_csrf_token($csrfPost)) {
    if ($esPeticionAjax) {
        $responderJson(403, false, 'danger', 'La sesión o token de seguridad expiró.', '../conex/salir.php');
    }
    redirigir_salida_cse(1);
}

$eco = (int)($_SESSION['Economico'] ?? 0);
if ($eco <= 0) {
    if ($esPeticionAjax) {
        $responderJson(403, false, 'danger', 'Sesión de usuario inválida.', '../conex/salir.php');
    }
    redirigir_salida_cse(1);
}

$accionRev = trim((string)($_POST['accion_rev'] ?? 'mostrar'));
if (!in_array($accionRev, ['mostrar', 'aceptar', 'rechazar'], true)) {
    $renderizarAviso('Acci&oacute;n de revisi&oacute;n no v&aacute;lida.');
}

$matricula = trim((string)($_POST['matricula'] ?? ''));
if (!preg_match('/^\d{6,12}$/', $matricula)) {
    $renderizarAviso('La matr&iacute;cula proporcionada no es v&aacute;lida.');
}

require_once __DIR__ . "/../conex/cnnServEsc.php";

// =========================================================================
// BLOQUE A: PROCESAMIENTO DE ACEPTACIÓN O RECHAZO (FUSIÓN ni_rev_si / ni_rev_no)
// =========================================================================
if ($accionRev === 'aceptar' || $accionRev === 'rechazar') {
    $limpiarTexto = static function (string $valor, int $maxLen = 250): string {
        $limpio = preg_replace('/[\x00-\x1F\x7F]/u', '', trim($valor)) ?? '';
        return mb_substr($limpio, 0, $maxLen, 'UTF-8');
    };

    $exti = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', (string)($_POST['exti'] ?? '')) ?? '');
    $extp = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', (string)($_POST['extp'] ?? '')) ?? '');

    $nom        = $limpiarTexto((string)($_POST['nombres'] ?? ''), 100);
    $pat        = $limpiarTexto((string)($_POST['paterno'] ?? ''), 100);
    $mat        = $limpiarTexto((string)($_POST['materno'] ?? ''), 100);
    $apellidos  = $limpiarTexto((string)($_POST['apellidos'] ?? trim($pat . ' ' . $mat)), 200);
    $correoPost = trim((string)($_POST['correo'] ?? ''));
    $correoBd   = '';

    // Validaciones específicas por acción
    $tipo  = 0;
    $nivel = 0;
    $div   = 0;
    $car   = 0;
    $nss   = '0';
    $viden = false;
    $vpago = false;
    $iiden = '';
    $ipago = '';

    if ($accionRev === 'aceptar') {
        $tipoVal  = filter_input(INPUT_POST, 'tipo', FILTER_VALIDATE_INT);
        $nivelVal = filter_input(INPUT_POST, 'nivel', FILTER_VALIDATE_INT);
        $divVal   = filter_input(INPUT_POST, 'division', FILTER_VALIDATE_INT);
        $carVal   = filter_input(INPUT_POST, 'carrera', FILTER_VALIDATE_INT);

        if (
            $tipoVal === false || $tipoVal === null ||
            $nivelVal === false || $nivelVal === null ||
            $divVal === false || $divVal === null ||
            $carVal === false || $carVal === null
        ) {
            $renderizarAviso('Los datos acad&eacute;micos recibidos no son v&aacute;lidos.');
        }

        $tipo  = (int)$tipoVal;
        $nivel = (int)$nivelVal;
        $div   = (int)$divVal;
        $car   = (int)$carVal;

        if ($nom === '') {
            $renderizarAviso('El nombre del alumno es obligatorio.');
        }

        $nssRaw = trim((string)($_POST['nss'] ?? ''));
        $nss    = preg_match('/^\d{1,15}$/', $nssRaw) ? $nssRaw : '0';

        if (isset($_POST['viden']) || isset($_POST['vpago'])) {
            $renderizarAviso('Hay casillas de incumplimiento marcadas; desm&aacute;rcalas para aceptar el tr&aacute;mite.', 'Aviso', false, 'warning');
        }
    } else {
        $viden = isset($_POST['viden']);
        $vpago = isset($_POST['vpago']);
        $iiden = $limpiarTexto((string)($_POST['iiden'] ?? ''), 250);
        $ipago = $limpiarTexto((string)($_POST['ipago'] ?? ''), 250);

        if (!$viden && !$vpago && $iiden === '' && $ipago === '') {
            $renderizarAviso('Debe seleccionar al menos un motivo de rechazo o capturar una observaci&oacute;n.', 'Aviso', false, 'warning');
        }
    }

    $conectID          = null;
    $stmt              = null;
    $errorBD           = false;
    $yaRegistrada      = false;
    $sinPendiente      = false;
    $transaccionActiva = false;
    $fecha             = date('Y-m-d H:i:s');

    try {
        $conectID = crearConexionEsc();
        if (!($conectID instanceof mysqli)) {
            throw new RuntimeException('No se pudo establecer conexión con la base de datos.');
        }

        mysqli_set_charset($conectID, 'utf8mb4');
        mysqli_begin_transaction($conectID);
        $transaccionActiva = true;

        if ($accionRev === 'aceptar') {
            // 1. Verificar si ya existe registro en cred_imp_reg
            $stmt = mysqli_prepare($conectID, "SELECT 1 FROM cred_imp_reg WHERE matricula = ? LIMIT 1 FOR UPDATE");
            mysqli_stmt_bind_param($stmt, "s", $matricula);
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
                // 2. Verificar que alumno_nix siga pendiente (band_envio = 1) y obtener correop2 directo de la BD
                $stmt = mysqli_prepare($conectID, "SELECT correop2 FROM alumno_nix WHERE matricula = ? AND band_envio = 1 LIMIT 1 FOR UPDATE");
                mysqli_stmt_bind_param($stmt, "s", $matricula);
                mysqli_stmt_execute($stmt);
                $resAlu  = mysqli_stmt_get_result($stmt);
                $filaAlu = mysqli_fetch_assoc($resAlu);
                mysqli_free_result($resAlu);
                mysqli_stmt_close($stmt);
                $stmt = null;

                if (!$filaAlu) {
                    $sinPendiente = true;
                    mysqli_rollback($conectID);
                    $transaccionActiva = false;
                } else {
                    $correoBd = trim((string)($filaAlu['correop2'] ?? ''));

                    // 3. Actualizar o insertar NSS si es distinto de 0
                    if ($nss !== '0') {
                        $stmt = mysqli_prepare($conectID, "SELECT 1 FROM nss WHERE num = ? LIMIT 1");
                        mysqli_stmt_bind_param($stmt, "s", $matricula);
                        mysqli_stmt_execute($stmt);
                        $resNss    = mysqli_stmt_get_result($stmt);
                        $existeNss = (bool)mysqli_fetch_assoc($resNss);
                        mysqli_free_result($resNss);
                        mysqli_stmt_close($stmt);
                        $stmt = null;

                        if ($existeNss) {
                            $stmt = mysqli_prepare($conectID, "UPDATE nss SET nss = ?, fech_reg_upd = ? WHERE num = ?");
                            mysqli_stmt_bind_param($stmt, "sss", $nss, $fecha, $matricula);
                        } else {
                            $stmt = mysqli_prepare($conectID, "INSERT INTO nss (num, nss, fech_reg_upd) VALUES (?, ?, ?)");
                            mysqli_stmt_bind_param($stmt, "sss", $matricula, $nss, $fecha);
                        }
                        mysqli_stmt_execute($stmt);
                        mysqli_stmt_close($stmt);
                        $stmt = null;
                    }

                    // 4. Insertar autorización de impresión
                    $sqlIns = "INSERT INTO cred_imp_reg 
                               (matricula, usuario, nombre, ap_pat, ap_mat, tipo, divi, nivel, plan, band_imp, impresion, fecha_reg, fecha_act) 
                               VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1, 0, ?, ?)";
                    $stmt = mysqli_prepare($conectID, $sqlIns);
                    mysqli_stmt_bind_param(
                        $stmt,
                        "sisssiiiiss",
                        $matricula,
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

                    // 5. Marcar alumno_nix como aceptado
                    $sqlUpd = "UPDATE alumno_nix SET band_envio = 2, band_rev = 1, reg_rev = ?, usu_rev = ? WHERE matricula = ? AND band_envio = 1";
                    $stmt   = mysqli_prepare($conectID, $sqlUpd);
                    mysqli_stmt_bind_param($stmt, "sis", $fecha, $eco, $matricula);
                    mysqli_stmt_execute($stmt);
                    mysqli_stmt_close($stmt);
                    $stmt = null;

                    mysqli_commit($conectID);
                    $transaccionActiva = false;
                }
            }
        } else {
            // Rechazo: bloquear fila pendiente en alumno_nix y recuperar datos + correop2 directo de la BD
            $stmt = mysqli_prepare($conectID, "SELECT nombre, ap_pat, ap_mat, exti, extp, correop2 FROM alumno_nix WHERE matricula = ? AND band_envio = 1 LIMIT 1 FOR UPDATE");
            mysqli_stmt_bind_param($stmt, "s", $matricula);
            mysqli_stmt_execute($stmt);
            $resAlu   = mysqli_stmt_get_result($stmt);
            $datosAlu = mysqli_fetch_assoc($resAlu);
            mysqli_free_result($resAlu);
            mysqli_stmt_close($stmt);
            $stmt = null;

            if (!$datosAlu) {
                $sinPendiente = true;
                mysqli_rollback($conectID);
                $transaccionActiva = false;
            } else {
                $correoBd = trim((string)($datosAlu['correop2'] ?? ''));

                if ($nom === '') {
                    $nom = trim((string)($datosAlu['nombre'] ?? ''));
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
                mysqli_stmt_bind_param($stmt, "s", $matricula);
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
        error_log('Error SQL en ni_rev.php (' . $accionRev . '): ' . $e->getMessage());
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
        if ($esPeticionAjax) {
            $responderJson(500, false, 'danger', 'Ocurrió un error al procesar la consulta en la base de datos.');
        }
        redirigir_error_cse(1, 100, 1, '../admin/ni.php');
    }

    if ($yaRegistrada) {
        $renderizarAviso('El alumno ya cuenta con un registro de impresi&oacute;n de credencial, favor de revisar.', 'Aviso', false, 'warning');
    }

    if ($sinPendiente) {
        $renderizarAviso('El registro del alumno ya fue procesado anteriormente o no tiene env&iacute;o pendiente.', 'Aviso', false, 'warning');
    }

    // Eliminar archivos temporales tras confirmar la transacción en BD
    $eliminarArchivoSeguro(__DIR__ . '/Identificacion', $matricula, $exti);
    $eliminarArchivoSeguro(__DIR__ . '/Pagos', $matricula, $extp);

    // Determinar correo destino priorizando correop2 de la BD
    $correoDestino = '';
    foreach ([$correoBd, $correoPost] as $candidato) {
        $candidatoLimpio = trim((string)(preg_replace('/[\x00-\x1F\x7F\s]+/', '', $candidato) ?? ''));
        if ($candidatoLimpio !== '' && filter_var($candidatoLimpio, FILTER_VALIDATE_EMAIL) !== false) {
            $correoDestino = $candidatoLimpio;
            break;
        }
    }

    if ($correoDestino === '') {
        $renderizarAviso('El tr&aacute;mite se proces&oacute; en el sistema, pero el alumno no tiene un correo electr&oacute;nico v&aacute;lido registrado en correop2.', 'Aviso', true, 'warning');
    }

    // Construir cuerpo de correo y enviar con la función centralizada de lib.php
    $dirEmailCC  = "credencial.cse@azc.uam.mx";
    $dirEmailCC3 = match ($eco) {
        16504   => "gmi@azc.uam.mx",
        16639   => "mdcgr@azc.uam.mx",
        37112   => "gnv@azc.uam.mx",
        27479   => "mcre@azc.uam.mx",
        default => "credencial.cse@azc.uam.mx",
    };

    $subject           = "Trámite de credencial nuevo ingreso - " . $matricula;
    $nombreCompletoEsc = $esc(trim($nom . ' ' . $apellidos));

    $cadini = "<a href=\"https://www.azc.uam.mx/\"><img src=\"cid:imagen_cid\" alt=\"UAM Azcapotzalco\"></a><div>&nbsp;</div><div><h5>Estimad@: " . $nombreCompletoEsc . "</h5></div><div>&nbsp;</div><div>Esperando te encuentres bien, el motivo del mensaje es brindarte informaci&oacute;n sobre tu tr&aacute;mite de credencial de nuevo ingreso:</div>";
    $cadfin = "<div>&nbsp;</div>Cualquier duda o aclaraci&oacute;n puedes enviarnos un correo electr&oacute;nico con tu matr&iacute;cula, nombre completo, unidad, divisi&oacute;n y plan de estudios (licenciatura o posgrado) a:<div>&nbsp;</div><a href=\"mailto:credencial.cse@azc.uam.mx\">credencial.cse@azc.uam.mx</a><div>&nbsp;</div><div>&nbsp;</div><div align=\"center\">Atentamente</div><div>&nbsp;</div><div align=\"center\">Universidad Aut&oacute;noma Metropolitana - Unidad Azcapotzalco</div><div align=\"center\">Coordinaci&oacute;n de Sistemas Escolares</div><div align=\"center\">Secci&oacute;n de An&aacute;lisis y Programaci&oacute;n Escolar</div><div>&nbsp;</div>";

    if ($accionRev === 'aceptar') {
        $cadcal = "<div>&nbsp;</div><div>&iexcl;&iexcl;&iexcl;Felicidades tus documentos fueron aceptados!!!, te invito a solicitar tu cita para entrega de credencial, por favor sigue los siguientes pasos:<div>&nbsp;</div><ol><li>Ingresa a la siguiente liga con tus datos personales:</li><div>&nbsp;</div><a href=\"https://cse2.azc.uam.mx/credni/\">Solicitud de cita</a><div>&nbsp;</div><li>Una vez ingresado, da clic en el <strong>bot&oacute;n de solicitar cita</strong>, la solicitud de cita se te otorgar&aacute; el siguiente d&iacute;a y horario h&aacute;bil disponible, para lo cual, el d&iacute;a que te presentes a tu cita deber&aacute;s traer tu solicitud impresa y una identificaci&oacute;n oficial vigente; en caso de no poder asistir el d&iacute;a de tu cita, favor de presentarte cualquier otro d&iacute;a h&aacute;bil, igualmente con tu identificaci&oacute;n oficial y la solicitud impresa, no importando que esta &uacute;ltima tenga una fecha anterior.<div>&nbsp;</div></li><li>Para revisar los d&iacute;as h&aacute;biles te invito a consultar el siguiente calendario:</li><div>&nbsp;</div><a href=\"https://www.uam.mx/calendario/index.html\">Calendario Escolar</a><div>&nbsp;</div></ol><div>&nbsp;</div><div>Para mayor informaci&oacute;n te invito a que visites las siguientes ligas:<div>&nbsp;</div><a href=\"https://cse.azc.uam.mx/ni\">Informaci&oacute;n importante para alumnos de nuevo ingreso</a></div><div>&nbsp;</div><a href=\"https://www.google.com/maps/place/Universidad+Aut%C3%B3noma+Metropolitana+Azcapotzalco/@19.5042263,-99.1868814,17z\">¿C&oacute;mo llegar a la UAM Azcapotzalco?</a><div>&nbsp;</div><a href=\"https://www.azc.uam.mx/docs/proteccioncivil/PlanoPuntosReunionUAMA.pdf\">Mapa de la UAM Azcapotzalco</a><div>&nbsp;</div><a href=\"https://www.azc.uam.mx/guia-pantera\">Gu&iacute;a Pantera &iexcl;Conoce tu Casa Abierta al Tiempo!</a><div>&nbsp;</div>";
        $mensajeCorreo = $cadini . $cadcal . $cadfin;
    } else {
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

        $cadReenvio = "<div>&nbsp;</div><div>&nbsp;</div><div>Te invitamos a volver a subir tu informaci&oacute;n:<div>&nbsp;</div><a href=\"https://cse2.azc.uam.mx/credni/\">Da clic aqu&iacute; para volver a subir tu informaci&oacute;n.</a></div><div>&nbsp;</div>";
        $mensajeCorreo = $cadini . $cadiden . $cadiden2 . $cadpago . $cadpago2 . $cadReenvio . $cadfin;
    }

    $envioCorreo = enviar_correo_cse(
        1,
        $correoDestino,
        $subject,
        $mensajeCorreo,
        [$dirEmailCC, $dirEmailCC3],
        ['imagen_cid' => __DIR__ . '/../imgs/logos/uamcse.png']
    );

    if ($envioCorreo['ok']) {
        $msgExito = ($accionRev === 'aceptar')
            ? 'Tr&aacute;mite aceptado y correo enviado correctamente a ' . $esc($correoDestino) . '.'
            : 'Tr&aacute;mite rechazado y correo enviado correctamente a ' . $esc($correoDestino) . '.';
        $renderizarAviso($msgExito, 'Aviso', true, 'success');
    }

    $detalleSmtp = $esc($envioCorreo['error']);
    $msgParcial  = ($accionRev === 'aceptar')
        ? 'El tr&aacute;mite fue aceptado en el sistema, pero no se pudo enviar el correo a ' . $esc($correoDestino) . ' (' . $detalleSmtp . ').'
        : 'El rechazo fue registrado en el sistema, pero no se pudo enviar el correo a ' . $esc($correoDestino) . ' (' . $detalleSmtp . ').';
    $renderizarAviso($msgParcial, 'Aviso', true, 'warning');
}

// =========================================================================
// BLOQUE B: CARGA DE DATOS PARA VISUALIZAR LA REVISIÓN DEL ALUMNO
// =========================================================================
$conectID  = null;
$stmt      = null;
$errorBD   = false;
$yaImpresa = false;
$nss2      = '';
$alumno    = null;

try {
    $conectID = crearConexionEsc();
    if (!($conectID instanceof mysqli)) {
        throw new RuntimeException('No se pudo establecer conexión con la base de datos.');
    }

    mysqli_set_charset($conectID, 'utf8mb4');

    // Consulta 1: Verificar si ya se imprimió su credencial de nuevo ingreso
    $sqlImp = "SELECT 1 FROM cred_imp_reg WHERE matricula = ? AND impresion = 1 ORDER BY fecha_imp DESC LIMIT 1";
    $stmt   = mysqli_prepare($conectID, $sqlImp);
    mysqli_stmt_bind_param($stmt, "s", $matricula);
    mysqli_stmt_execute($stmt);
    $resImp = mysqli_stmt_get_result($stmt);
    if (mysqli_fetch_assoc($resImp)) {
        $yaImpresa = true;
    }
    mysqli_free_result($resImp);
    mysqli_stmt_close($stmt);
    $stmt = null;

    if (!$yaImpresa) {
        // Consulta 2: Obtener NSS
        $sqlNss = "SELECT nss FROM nss WHERE num = ? LIMIT 1";
        $stmt   = mysqli_prepare($conectID, $sqlNss);
        mysqli_stmt_bind_param($stmt, "s", $matricula);
        mysqli_stmt_execute($stmt);
        $resNss = mysqli_stmt_get_result($stmt);
        if ($rowNss = mysqli_fetch_assoc($resNss)) {
            $nss2 = trim((string)($rowNss['nss'] ?? ''));
        }
        mysqli_free_result($resNss);
        mysqli_stmt_close($stmt);
        $stmt = null;

        // Consulta 3: Obtener datos del alumno de nuevo ingreso
        $sqlAlu = "SELECT alu.matricula, alu.divi, alu.plan, plan.turno, alu.estado, 
                          alu.ap_pat, alu.ap_mat, alu.nombre, alu.gen, alu.trim_ing, 
                          alu.band_rev, alu.exti, alu.extp, plan.descripcion, 
                          alu.correop2, estado.descripcion AS desestado 
                   FROM alumno_nix AS alu 
                   LEFT JOIN plan ON alu.plan = plan.planid 
                   LEFT JOIN estado ON alu.estado = estado.estadoid 
                   WHERE alu.matricula = ? 
                   LIMIT 1";
        $stmt   = mysqli_prepare($conectID, $sqlAlu);
        mysqli_stmt_bind_param($stmt, "s", $matricula);
        mysqli_stmt_execute($stmt);
        $resAlu = mysqli_stmt_get_result($stmt);
        $alumno = mysqli_fetch_assoc($resAlu) ?: null;
        mysqli_free_result($resAlu);
        mysqli_stmt_close($stmt);
        $stmt = null;
    }
} catch (Throwable $e) {
    error_log('Error en ni_rev.php (consulta): ' . $e->getMessage());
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
    redirigir_error_cse(1, 100, 1, '../admin/ni.php');
}

if ($yaImpresa) {
    $renderizarAviso('Ya se le ha impreso su credencial de nuevo ingreso.');
}

if ($alumno === null) {
    redirigir_error_cse(1, 101, 1, '../admin/ni.php');
}

$limpiarEspacios = static function (string $cadena): string {
    $sinEntidades = str_replace(["&emsp;", "&nbsp;", "&ensp;", "\t"], '', $cadena);
    return trim((string)(preg_replace('/\s+/', ' ', $sinEntidades) ?? ''));
};

$nummat    = substr($matricula, 4, 1);
$trimestre = trim((string)($alumno['trim_ing'] ?? ''));
$trim      = ($trimestre !== '') ? trima($trimestre) : '';
$band_rev  = (int)($alumno['band_rev'] ?? 0);
$estado    = (int)($alumno['estado'] ?? 0);

if ($band_rev === 1) {
    $renderizarAviso('El alumn@ ya est&aacute; en proceso de revisi&oacute;n de documentos.');
}

if ($estado !== 1 && $estado !== 11) {
    $renderizarAviso('No es posible tramitarle la credencial por el estado actual del alumno.', 'Revisi&oacute;n de informaci&oacute;n');
}

$nombresRaw   = $limpiarEspacios((string)($alumno['nombre'] ?? ''));
$appatRaw     = $limpiarEspacios((string)($alumno['ap_pat'] ?? ''));
$apmatRaw     = $limpiarEspacios((string)($alumno['ap_mat'] ?? ''));
$apellidosRaw = trim($appatRaw . ' ' . $apmatRaw);
$nombreRaw    = trim($nombresRaw . ' ' . $apellidosRaw);

$nombres   = $esc($nombresRaw);
$appat     = $esc($appatRaw);
$apmat     = $esc($apmatRaw);
$apellidos = $esc($apellidosRaw);
$nombre    = $esc($nombreRaw);

$extiRaw       = trim((string)($alumno['exti'] ?? ''));
$extpRaw       = trim((string)($alumno['extp'] ?? ''));
$exti          = $esc($extiRaw);
$extp          = $esc($extpRaw);
$correoBdVista = trim((string)(preg_replace('/[\x00-\x1F\x7F\s]+/', '', (string)($alumno['correop2'] ?? '')) ?? ''));
$correoRaw     = ($correoBdVista !== '' && filter_var($correoBdVista, FILTER_VALIDATE_EMAIL) !== false)
    ? $correoBdVista
    : ('al' . $matricula . '@azc.uam.mx');
$email         = $esc($correoRaw);
$sexo          = $esc(trim((string)($alumno['gen'] ?? '')));
$plan2         = $esc(trim((string)($alumno['plan'] ?? '')));
$nomlic        = $esc(trim((string)($alumno['descripcion'] ?? '')));
$divic         = $esc(trim((string)($alumno['divi'] ?? '')));
$matriculaEsc  = $esc($matricula);
$trimEsc       = $esc($trim);
$nssEsc        = $esc($nss2);

$archivoIden = $resolverArchivoSeguro(__DIR__ . '/Identificacion', $matricula, $extiRaw);
$archivoPago = $resolverArchivoSeguro(__DIR__ . '/Pagos', $matricula, $extpRaw);

echo pcse(1, 1, $csrfTokenRaw, $menuAgrupado, $cspNonce);
?>
<div class="contenido-int">
<div class="row justify-content-center" align="center">
<div class="subtitulo-rojo">Revisi&oacute;n de informaci&oacute;n</div>
  <div>&nbsp;</div>
  <div id="ni_rev_inf" aria-live="polite"></div>

  <form action="ni_rev.php" name="credni" method="POST" id="credni" novalidate>
    <input type="hidden" name="csrf_token" value="<?= $csrfTokenSeguro ?>">
    <input type="hidden" name="accion_rev" id="accion_rev" value="aceptar">
    <input type="hidden" name="nombres" value="<?= $nombres ?>">
    <input type="hidden" name="apellidos" value="<?= $apellidos ?>">
    <input type="hidden" name="paterno" value="<?= $appat ?>">
    <input type="hidden" name="materno" value="<?= $apmat ?>">
    <input type="hidden" name="sexo" value="<?= $sexo ?>">
    <input type="hidden" name="carrera" value="<?= $plan2 ?>">
    <input type="hidden" name="exti" value="<?= $exti ?>">
    <input type="hidden" name="extp" value="<?= $extp ?>">
    <?php if ($nummat === '8'): ?>
    <input type="hidden" name="nivel" value="2">
    <input type="hidden" name="tipo" value="10">
    <?php else: ?>
    <input type="hidden" name="nivel" value="1">
    <input type="hidden" name="tipo" value="1">
    <?php endif; ?>
    <input type="hidden" name="modo" value="matricula">
    <input type="hidden" name="division" value="<?= $divic ?>">

    <div class="form-field">
      <label for="nombre" class="form-label">Nombre completo del alumno:</label>
      <input
        type="text"
        class="form-control"
        id="nombre"
        name="nombre"
        autocomplete="off"
        value="<?= $nombre ?>"
        readonly required
      >
      <div class="form-text"></div>
    </div>
    <div>&nbsp;</div>
    <div class="form-field">
      <label for="lic" class="form-label">Nombre de la licenciatura o posgrado:</label>
      <input
        type="text"
        class="form-control"
        id="lic"
        name="lic"
        autocomplete="off"
        value="<?= $nomlic ?>"
        readonly required
      >
      <div class="form-text"></div>
    </div>
    <div>&nbsp;</div>
    <div class="form-field">
      <label for="matricula" class="form-label">Matr&iacute;cula:</label>
      <input
        type="text"
        class="form-control"
        id="matricula"
        name="matricula"
        autocomplete="off"
        value="<?= $matriculaEsc ?>"
        readonly required
      >
      <div class="form-text"></div>
    </div>
    <div>&nbsp;</div>
    <div class="form-field">
      <label for="trim" class="form-label">Trimestre de ingreso:</label>
      <input
        type="text"
        class="form-control"
        id="trim"
        name="trim"
        autocomplete="off"
        value="<?= $trimEsc ?>"
        readonly required
      >
      <div class="form-text"></div>
    </div>
    <div>&nbsp;</div>
    <div class="form-field">
      <label for="nss" class="form-label">N&uacute;mero de Seguridad Social:</label>
      <input
        type="text"
        class="form-control"
        id="nss"
        name="nss"
        autocomplete="off"
        value="<?= $nssEsc ?>"
        readonly required
      >
      <div class="form-text"></div>
    </div>
    <div>&nbsp;</div>
    <div class="form-field">
      <?php if ($correoBdVista !== ''): ?>
      <label for="correo" class="form-label">Correo Electr&oacute;nico:</label>
      <?php else: ?>
      <label for="correo" class="form-label">Correo Electr&oacute;nico Institucional:</label>
      <?php endif; ?>
      <input
        type="text"
        class="form-control"
        id="correo"
        name="correo"
        autocomplete="off"
        value="<?= $email ?>"
        readonly required
      >
      <div class="form-text"></div>
    </div>
    <div>&nbsp;</div>
    <div class="form-field">
      <label for="iden" class="form-label" style="display: block">Identificaci&oacute;n</label>
      <?php if ($archivoIden !== ''): ?>
      <a href="./Identificacion/<?= $esc($archivoIden) ?>" target="_blank" rel="noopener noreferrer">
        <img src="./Identificacion/<?= $esc($archivoIden) ?>" class="img-thumbnail" alt="Identificaci&oacute;n <?= $matriculaEsc ?>" name="iden" id="iden" width="100%">
      </a>
      <?php else: ?>
      <span class="text-muted">Archivo de identificaci&oacute;n no disponible o no v&aacute;lido</span>
      <?php endif; ?>
      <div class="form-text"></div>
    </div>
	 <div>&nbsp;</div>
	  <div class="form-field">
  <input type="checkbox" name="viden" id="viden" value="1" class="check check-lg" />
  <label for="viden">Selecciona este boton, si la identificacion no cumple con los requisitos</label>
</div>
	 <div>&nbsp;</div>
	  <div class="form-field">
      <label for="iiden" class="form-label">Comentarios adicionales sobre la identificaci&oacute;n</label>
      <input
        type="text"
        class="form-control"
        id="iiden"
        name="iiden"
        autocomplete="off"
		maxlength="250"	 
      >
      <div class="form-text"></div>
    </div>
    <div>&nbsp;</div>
    <div class="form-field">
      <label for="pago" class="form-label" style="display: block">Pago</label>
      <?php if ($archivoPago !== ''): ?>
      <a href="./Pagos/<?= $esc($archivoPago) ?>" target="_blank" rel="noopener noreferrer">
        <img src="./Pagos/<?= $esc($archivoPago) ?>" class="img-thumbnail" alt="Pago <?= $matriculaEsc ?>" name="pago" id="pago" width="100%">
      </a>
      <?php else: ?>
      <span class="text-muted">Archivo de pago no disponible o no v&aacute;lido</span>
      <?php endif; ?>
      <div class="form-text"></div>
    </div>
	 <div>&nbsp;</div>
	  <div class="form-field">
  <input type="checkbox" name="vpago" id="vpago" value="1" class="check check-lg" />
  <label for="vpago">Selecciona este boton, si el pago &oacute; comprobante no cumple con los requisitos</label>
</div>
	 <div>&nbsp;</div>
	  <div class="form-field">
      <label for="ipago" class="form-label">Comentarios adicionales sobre el pago</label>
      <input
        type="text"
        class="form-control"
        id="ipago"
        name="ipago"
        autocomplete="off"
		maxlength="250"	 
      >
      <div class="form-text"></div>
    </div>
    <div>&nbsp;</div>
  </form>

  <div align="center">
    <div class="row" align="center">
      <div class="sm:col-4 p-3 mx-auto">
        <button type="submit" form="credni" id="btnAceptarNi" class="w-50 btn-solid theme-success"><i class="bi bi-arrow-right-square"></i>&nbsp;Aceptar</button>
      </div>
      <div class="sm:col-4 p-3 mx-auto">
        <button type="submit" form="credni" id="btnRechazarNi" class="w-50 btn-solid theme-danger"><i class="bi bi-x-square"></i>&nbsp;Rechazar</button>
      </div>
      <div class="sm:col-4 p-3 mx-auto">
        <a href="ni.php" class="w-50 btn-solid theme-primary" role="button"><i class="bi bi-arrow-left-square"></i>&nbsp;Regresar</a>
      </div>
    </div>
  </div>

  <div>&nbsp;</div>
  <div>&nbsp;</div>
</div></div>
<?php
echo fcse(1, 1);
?>
<script nonce="<?= $nonceSeguro ?>">
document.addEventListener("DOMContentLoaded", function() {
  const contenedorRespuesta = document.getElementById("ni_rev_inf");
  let envioEnCurso = false;

  function crearBannerAlerta(texto, tipoAlerta = "danger") {
    const div = document.createElement("div");
    div.className = `alert alert-${tipoAlerta} text-center`;
    div.setAttribute("role", "alert");

    const strong = document.createElement("strong");
    strong.textContent = texto;
    div.appendChild(strong);
    return div;
  }

  function limpiarErrores(scope = document) {
    scope.querySelectorAll(".is-invalid").forEach((el) => {
      el.classList.remove("is-invalid");
      el.removeAttribute("aria-invalid");
      el.style.borderColor = "";
      el.style.boxShadow = "";
    });

    scope.querySelectorAll(".js-alerta-inline").forEach((alerta) => alerta.remove());

    scope.querySelectorAll(".form-text[data-texto-original]").forEach((ft) => {
      ft.textContent = ft.getAttribute("data-texto-original");
      ft.classList.remove("text-danger", "fw-bold");
    });
  }

  function marcarCampoFaltante(elemento, leyenda, tipoAlerta = "danger", formFallback = null) {
    limpiarErrores();

    if (contenedorRespuesta) {
      contenedorRespuesta.innerHTML = "";
      contenedorRespuesta.appendChild(crearBannerAlerta(leyenda, tipoAlerta));
    }

    const formulario = elemento ? elemento.closest("form") : formFallback;
    if (formulario) {
      const alertaForm = crearBannerAlerta(leyenda, tipoAlerta);
      alertaForm.classList.add("js-alerta-inline", "mb-3");
      formulario.insertBefore(alertaForm, formulario.firstChild);
    }

    if (!elemento) {
      if (contenedorRespuesta) {
        contenedorRespuesta.scrollIntoView({ behavior: "smooth", block: "center" });
      }
      return;
    }

    elemento.classList.add("is-invalid");
    elemento.setAttribute("aria-invalid", "true");
    elemento.style.borderColor = "#dc3545";
    elemento.style.boxShadow = "0 0 0 0.25rem rgba(220, 53, 69, 0.25)";

    const campoContenedor = elemento.closest(".form-field");
    if (campoContenedor) {
      const formText = campoContenedor.querySelector(".form-text");
      if (formText) {
        if (!formText.hasAttribute("data-texto-original")) {
          formText.setAttribute("data-texto-original", formText.textContent);
        }
        formText.textContent = leyenda;
        formText.classList.add("text-danger", "fw-bold");
      }
    }

    elemento.scrollIntoView({ behavior: "smooth", block: "center" });
    elemento.focus({ preventScroll: true });
  }

  function bloquearBotonesAccion(btnActivo) {
    envioEnCurso = true;
    const btnAceptar = document.getElementById("btnAceptarNi");
    const btnRechazar = document.getElementById("btnRechazarNi");

    [btnAceptar, btnRechazar].forEach((btn) => {
      if (!btn) return;
      if (!btn.hasAttribute("data-texto-original")) {
        btn.setAttribute("data-texto-original", btn.innerHTML);
      }
      btn.disabled = true;
    });

    if (btnActivo) {
      btnActivo.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>&nbsp;Procesando...';
    }
  }

  function restaurarBotonesAccion() {
    envioEnCurso = false;
    ["btnAceptarNi", "btnRechazarNi"].forEach((id) => {
      const btn = document.getElementById(id);
      if (btn) {
        btn.disabled = false;
        if (btn.hasAttribute("data-texto-original")) {
          btn.innerHTML = btn.getAttribute("data-texto-original");
        }
      }
    });
  }

  window.addEventListener("pageshow", restaurarBotonesAccion);

  const formPrincipal = document.getElementById("credni");
  const inputAccion   = document.getElementById("accion_rev");
  const btnAceptar    = document.getElementById("btnAceptarNi");
  const btnRechazar   = document.getElementById("btnRechazarNi");
  const inputNombre   = document.getElementById("nombre");
  const inputLic      = document.getElementById("lic");
  const inputMat      = document.getElementById("matricula");
  const inputTrim     = document.getElementById("trim");
  const inputCorreo   = document.getElementById("correo");
  const checkViden    = document.getElementById("viden");
  const inputIiden    = document.getElementById("iiden");
  const checkVpago    = document.getElementById("vpago");
  const inputIpago    = document.getElementById("ipago");

  if (formPrincipal) {
    formPrincipal.addEventListener("submit", async function(e) {
      e.preventDefault();

      if (envioEnCurso) {
        return;
      }

      if (contenedorRespuesta) contenedorRespuesta.innerHTML = "";
      limpiarErrores(formPrincipal);

      const submitter = e.submitter || document.activeElement;
      const esRechazo = submitter && submitter.id === "btnRechazarNi";

      if (inputAccion) {
        inputAccion.value = esRechazo ? "rechazar" : "aceptar";
      }

      if (!inputNombre || inputNombre.value.trim() === "") {
        marcarCampoFaltante(inputNombre, "El nombre completo del alumno es obligatorio.", "danger", formPrincipal);
        return;
      }

      if (!inputLic || inputLic.value.trim() === "") {
        marcarCampoFaltante(inputLic, "La licenciatura o posgrado es obligatoria.", "danger", formPrincipal);
        return;
      }

      const matVal = inputMat ? inputMat.value.trim() : "";
      if (!/^\d{6,12}$/.test(matVal)) {
        marcarCampoFaltante(inputMat, "La matrícula del alumno no es válida.", "danger", formPrincipal);
        return;
      }

      if (!inputTrim || inputTrim.value.trim() === "") {
        marcarCampoFaltante(inputTrim, "El trimestre de ingreso es obligatorio.", "danger", formPrincipal);
        return;
      }

      const correoVal = inputCorreo ? inputCorreo.value.trim() : "";
      if (correoVal === "" || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(correoVal)) {
        marcarCampoFaltante(inputCorreo, "El correo electrónico del alumno es obligatorio y debe tener un formato válido.", "danger", formPrincipal);
        return;
      }

      if (esRechazo) {
        const tieneMotivo = (checkViden && checkViden.checked) ||
                            (checkVpago && checkVpago.checked) ||
                            (inputIiden && inputIiden.value.trim() !== "") ||
                            (inputIpago && inputIpago.value.trim() !== "");

        if (!tieneMotivo) {
          marcarCampoFaltante(
            checkViden,
            "Para rechazar el trámite, selecciona al menos una casilla de incumplimiento o escribe una observación.",
            "warning",
            formPrincipal
          );
          return;
        }

        if (!window.confirm(`¿Confirma que desea RECHAZAR la documentación de la matrícula ${matVal}?`)) {
          return;
        }

        bloquearBotonesAccion(btnRechazar);
      } else {
        if ((checkViden && checkViden.checked) || (checkVpago && checkVpago.checked)) {
          marcarCampoFaltante(
            checkViden && checkViden.checked ? checkViden : checkVpago,
            "Tienes marcada una casilla de incumplimiento; desmárcala para aceptar o presiona Rechazar.",
            "warning",
            formPrincipal
          );
          return;
        }

        if (!window.confirm(`¿Confirma que desea ACEPTAR la documentación de la matrícula ${matVal}?`)) {
          return;
        }

        bloquearBotonesAccion(btnAceptar);
      }

      try {
        const formData = new FormData(formPrincipal);
        const respuesta = await fetch("ni_rev.php", {
          method: "POST",
          body: formData,
          credentials: "same-origin",
          headers: {
            "X-Requested-With": "XMLHttpRequest",
            "Accept": "application/json"
          }
        });

        const textoRespuesta = await respuesta.text();
        let data = null;

        try {
          data = JSON.parse(textoRespuesta);
        } catch (parseErr) {
          console.error("Respuesta no JSON de ni_rev.php (HTTP " + respuesta.status + "):", textoRespuesta);
          throw new Error("El servidor respondió con un formato inesperado (HTTP " + respuesta.status + "). Revisa el log de errores de PHP.");
        }

        if (data.redirectUrl) {
          window.location.href = data.redirectUrl;
          return;
        }

        if (contenedorRespuesta) {
          contenedorRespuesta.innerHTML = "";
          const alerta = crearBannerAlerta(
            data.mensaje || "Operación finalizada.",
            data.tipo || (data.ok ? "success" : "danger")
          );
          contenedorRespuesta.appendChild(alerta);

          if (data.ok) {
            formPrincipal.style.display = "none";
            if (btnAceptar) btnAceptar.style.display = "none";
            if (btnRechazar) btnRechazar.style.display = "none";
          } else {
            restaurarBotonesAccion();
          }

          contenedorRespuesta.scrollIntoView({ behavior: "smooth", block: "center" });
        }
      } catch (error) {
        restaurarBotonesAccion();
        if (contenedorRespuesta) {
          contenedorRespuesta.innerHTML = "";
          contenedorRespuesta.appendChild(
            crearBannerAlerta(
              error && error.message ? error.message : "Error de comunicación con el servidor. Por favor, intente nuevamente.",
              "danger"
            )
          );
          contenedorRespuesta.scrollIntoView({ behavior: "smooth", block: "center" });
        }
      }
    });
  }
});
</script>
</body>
</html>