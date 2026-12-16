<?php
declare(strict_types=1);

require_once "../conex/lib.php";

iniciar_sesion_segura();
$cspNonce = obtener_csp_nonce();
enviar_cabeceras_seguridad($cspNonce);

/**
 * Envía una respuesta de error/alerta al cliente.
 * Si es una petición AJAX y se especifica $campo, responde JSON para que el cliente
 * muestre la leyenda y enfoque/seleccione automáticamente el campo faltante.
 */
function responderAlerta(string $mensaje, string $tipo = 'danger', int $codigoHttp = 200, ?string $campo = null): never
{
    $esAjax = strcasecmp((string)($_SERVER['HTTP_X_REQUESTED_WITH'] ?? ''), 'XMLHttpRequest') === 0;

    if ($esAjax && $campo !== null) {
        if (!headers_sent()) {
            http_response_code($codigoHttp);
            header('Content-Type: application/json; charset=UTF-8');
        }
        echo json_encode([
            'ok'      => false,
            'mensaje' => $mensaje,
            'tipo'    => $tipo,
            'campo'   => $campo,
        ], JSON_UNESCAPED_UNICODE);
        exit();
    }

    if (!headers_sent()) {
        http_response_code($codigoHttp);
        header('Content-Type: text/html; charset=UTF-8');
    }
    $seguro = htmlspecialchars($mensaje, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    echo '<div class="alert alert-' . $tipo . ' text-center" role="alert"><strong>' . $seguro . '</strong></div>';
    exit();
}

// 1. Exigir petición POST
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    responderAlerta('Método de petición no permitido.', 'danger', 405);
}

// 2. Verificar sesión autenticada y consistencia de huella (IP y User-Agent)
$uaActual = hash('sha256', (string)($_SERVER['HTTP_USER_AGENT'] ?? ''));
if (
    ($_SESSION['Usuario'] ?? '') !== 'sesion iniciada' ||
    empty($_SESSION['Economico']) ||
    ($_SESSION['IP'] ?? '') !== ($_SERVER['REMOTE_ADDR'] ?? '') ||
    !hash_equals((string)($_SESSION['UA'] ?? ''), $uaActual)
) {
    responderAlerta('Su sesión ha expirado o no es válida. Por favor, inicie sesión nuevamente.', 'danger', 401);
}

// 3. Verificar permiso activo en $_SESSION['MenuOpciones'] para el módulo certit.php
$tienePermiso = false;
if (!empty($_SESSION['MenuOpciones']) && is_array($_SESSION['MenuOpciones'])) {
    foreach ($_SESSION['MenuOpciones'] as $opcion) {
        if (!is_array($opcion)) {
            continue;
        }
        $rutaLimpia = basename((string)parse_url(trim((string)($opcion['url'] ?? '')), PHP_URL_PATH));
        if ($rutaLimpia !== '' && strcasecmp($rutaLimpia, 'certit.php') === 0) {
            $tienePermiso = true;
            break;
        }
    }
}

if (!$tienePermiso) {
    responderAlerta('No cuenta con permisos activos para ejecutar esta operación.', 'danger', 403);
}

// 4. Validar token CSRF
$csrfPost = is_string($_POST['csrf_token'] ?? null) ? $_POST['csrf_token'] : null;
if (!verificar_csrf_token($csrfPost)) {
    responderAlerta('Token de seguridad inválido o caducado. Recargue la página e intente de nuevo.', 'danger', 403);
}

/**
 * Normaliza y valida fechas en formato aaaa/mm/dd o aaaa-mm-dd hacia Y-m-d.
 */
function normalizarFecha(string $fecha): ?string
{
    $fecha = trim($fecha);
    if ($fecha === '' || $fecha === '0000-00-00') {
        return null;
    }
    if (!preg_match('/^(\d{4})[\/\-](\d{2})[\/\-](\d{2})$/', $fecha, $m)) {
        return null;
    }
    $anio = (int)$m[1];
    $mes  = (int)$m[2];
    $dia  = (int)$m[3];

    if (!checkdate($mes, $dia, $anio)) {
        return null;
    }
    return sprintf('%04d-%02d-%02d', $anio, $mes, $dia);
}

/**
 * Valida matrícula numérica (entre 6 y 12 dígitos).
 */
function esMatriculaValida(string $matricula): bool
{
    return (bool)preg_match('/^\d{6,12}$/', trim($matricula));
}

/**
 * Obtiene datos del alumno si la función auxiliar del SAE está disponible en el entorno.
 */
function obtenerDatosAlumnoSae(string $matricula): ?array
{
    if (!function_exists('obten_sae')) {
        return null;
    }
    $raw = (string)obten_sae($matricula);
    if ($raw === '') {
        return null;
    }
    $partes = explode('|', $raw);
    if (count($partes) < 5) {
        return null;
    }
    [$nombre, $apaterno, $amaterno, $division, $carrera] = $partes;
    if ($nombre === 'No Disponible' || $nombre === '') {
        return null;
    }
    return [
        'nombre'   => trim("$nombre $apaterno $amaterno"),
        'division' => trim($division),
        'carrera'  => trim($carrera),
    ];
}

require_once "../conex/cnnServTitulos.php";

$modo         = trim((string)($_POST['modo'] ?? 'archivo'));
$csrfSeguro   = htmlspecialchars((string)($_SESSION['csrf_token'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$esc          = static fn(string $s): string => htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$conectID     = null;
$rutaTemporal = '';

try {
    $conectID = crearConexionTit();
    if (!($conectID instanceof mysqli)) {
        throw new RuntimeException('No se pudo establecer conexión con la base de datos.');
    }

    mysqli_set_charset($conectID, 'utf8mb4');

    // =========================================================================
    // MODO 1: GESTIÓN INDIVIDUAL POR MATRÍCULA (hasmatricula)
    // =========================================================================
    if ($modo === 'matricula') {
        $matricula = trim((string)($_POST['numeco'] ?? ''));
        $accion    = (int)($_POST['accion'] ?? 0);
        $db        = (int)($_POST['db'] ?? 0);

        if ($matricula === '') {
            responderAlerta('Favor de ingresar la Matrícula.', 'danger', 200, 'numeco');
        }
        if (!esMatriculaValida($matricula)) {
            responderAlerta('La Matrícula debe contener únicamente entre 6 y 12 dígitos numéricos.', 'danger', 200, 'numeco');
        }
        if (!in_array($accion, [1, 2, 3, 4], true)) {
            responderAlerta('Favor de seleccionar la Acción que desea realizar.', 'danger', 200, 'accion');
        }
        if (!in_array($db, [1, 2, 3], true)) {
            responderAlerta('Favor de seleccionar el Origen de los datos (Certificados, Títulos o Ambos).', 'danger', 200, 'db');
        }

        header('Content-Type: text/html; charset=UTF-8');
        $alumnoSae = obtenerDatosAlumnoSae($matricula);

        // ACCIÓN 1: CONSULTAR ESTADO ACTUAL (ACTIVO O HISTÓRICO)
        if ($accion === 1) {
            $rowCer = null;
            $rowTit = null;

            if ($db === 1 || $db === 3) {
                $stmt = mysqli_prepare($conectID, "SELECT clic, cesp, cmae, cdoc, no_oficio_envio, fecha_envio, no_oficio_recibido, fecha_recibido FROM certificadosactivo WHERE matricula = ? LIMIT 1");
                mysqli_stmt_bind_param($stmt, "s", $matricula);
                mysqli_stmt_execute($stmt);
                $res = mysqli_stmt_get_result($stmt);
                $rowCer = mysqli_fetch_assoc($res);
                mysqli_free_result($res);
                mysqli_stmt_close($stmt);
            }

            if ($db === 2 || $db === 3) {
                $stmt = mysqli_prepare($conectID, "SELECT cedula, tlic, tesp, tmae, tdoc, no_oficio_envio, fecha_envio, fecha_firma, no_oficio_recibido, fecha_recibido FROM titulosactivo WHERE matricula = ? LIMIT 1");
                mysqli_stmt_bind_param($stmt, "s", $matricula);
                mysqli_stmt_execute($stmt);
                $res = mysqli_stmt_get_result($stmt);
                $rowTit = mysqli_fetch_assoc($res);
                mysqli_free_result($res);
                mysqli_stmt_close($stmt);
            }

            if ($rowCer !== null || $rowTit !== null) {
                ?>
                <div class="card border-primary mb-3">
                  <div class="card-header bg-primary text-white text-center">
                    <strong>Consulta de Alumno(a) — Matr&iacute;cula: <?= $esc($matricula) ?></strong>
                  </div>
                  <div class="card-body">
                    <?php if ($alumnoSae !== null): ?>
                      <p class="mb-1"><strong>Nombre:</strong> <?= $esc($alumnoSae['nombre']) ?></p>
                      <p class="mb-1"><strong>Divisi&oacute;n:</strong> <?= $esc($alumnoSae['division']) ?></p>
                      <p class="mb-3"><strong>Carrera:</strong> <?= $esc($alumnoSae['carrera']) ?></p>
                    <?php endif; ?>

                    <?php if ($rowCer !== null): ?>
                      <div class="alert alert-info">
                        <h6 class="alert-heading mb-2"><strong>Estado de Certificado Activo</strong></h6>
                        <?php
                        $certListos = [];
                        if (($rowCer['clic'] ?? '') === 's') $certListos[] = 'Certificado de Licenciatura';
                        if (($rowCer['cesp'] ?? '') === 's') $certListos[] = 'Certificado de Especialización';
                        if (($rowCer['cmae'] ?? '') === 's') $certListos[] = 'Certificado de Maestría';
                        if (($rowCer['cdoc'] ?? '') === 's') $certListos[] = 'Certificado de Doctorado';
                        ?>
                        <?php if (empty($certListos)): ?>
                          <p class="mb-1"><strong>Tu certificado a&uacute;n no est&aacute; disponible.</strong></p>
                          <p class="mb-0 small">El Certificado de Estudios Total tiene una duraci&oacute;n aproximada de 10 d&iacute;as h&aacute;biles una vez admitido el tr&aacute;mite.</p>
                        <?php else: ?>
                          <p class="mb-0 text-success"><strong>Disponible para entrega:</strong> <?= $esc(implode(', ', $certListos)) ?>. Puedes pasar a recogerlo en Registro Acad&eacute;mico (Edificio T, Planta Baja).</p>
                        <?php endif; ?>
                      </div>
                    <?php endif; ?>

                    <?php if ($rowTit !== null): ?>
                      <div class="alert alert-secondary">
                        <h6 class="alert-heading mb-2"><strong>Estado de T&iacute;tulo o Grado Activo</strong> (Petici&oacute;n de C&eacute;dula: <?= $esc((string)($rowTit['cedula'] ?? 'NO')) ?>)</h6>
                        <?php
                        $titListos = [];
                        if (($rowTit['tlic'] ?? '') === 's') $titListos[] = 'Título de Licenciatura';
                        if (($rowTit['tesp'] ?? '') === 's') $titListos[] = 'Grado de Especialización';
                        if (($rowTit['tmae'] ?? '') === 's') $titListos[] = 'Grado de Maestría';
                        if (($rowTit['tdoc'] ?? '') === 's') $titListos[] = 'Grado de Doctorado';
                        ?>
                        <?php if (empty($titListos)): ?>
                          <p class="mb-1"><strong>Tu t&iacute;tulo o grado a&uacute;n no est&aacute; disponible (NO HA CONCLUIDO).</strong></p>
                          <p class="mb-0 text-danger small"><strong>Nota:</strong> Si no te presentas a firmar tu T&iacute;tulo o Grado en la fecha programada, tu tr&aacute;mite quedar&aacute; suspendido hasta que firmes el mismo.</p>
                        <?php else: ?>
                          <p class="mb-0 text-success"><strong>Disponible para entrega:</strong> <?= $esc(implode(', ', $titListos)) ?>. Puedes pasar a recogerlo en Registro Acad&eacute;mico (Edificio T, Planta Baja).</p>
                        <?php endif; ?>
                      </div>
                    <?php endif; ?>

                    <p class="text-muted small text-center mb-0">
                      Horario de atenci&oacute;n en Registro Acad&eacute;mico: Lunes a Viernes de 10:00 a 13:30 y 15:00 a 17:30 hrs (d&iacute;as de pago: 10:00 a 13:30 y 16:00 a 17:30 hrs).
                    </p>
                  </div>
                </div>
                <?php
                exit();
            }

            $certEntregado = false;
            $titEntregado  = false;

            if ($db === 1 || $db === 3) {
                $stmt = mysqli_prepare($conectID, "SELECT 1 FROM certificadoshistoria WHERE matricula = ? LIMIT 1");
                mysqli_stmt_bind_param($stmt, "s", $matricula);
                mysqli_stmt_execute($stmt);
                $res = mysqli_stmt_get_result($stmt);
                $certEntregado = (mysqli_fetch_assoc($res) !== null);
                mysqli_free_result($res);
                mysqli_stmt_close($stmt);
            }

            if ($db === 2 || $db === 3) {
                $stmt = mysqli_prepare($conectID, "SELECT 1 FROM tituloshistoria WHERE matricula = ? LIMIT 1");
                mysqli_stmt_bind_param($stmt, "s", $matricula);
                mysqli_stmt_execute($stmt);
                $res = mysqli_stmt_get_result($stmt);
                $titEntregado = (mysqli_fetch_assoc($res) !== null);
                mysqli_free_result($res);
                mysqli_stmt_close($stmt);
            }

            if (!$certEntregado && !$titEntregado) {
                responderAlerta("La matrícula {$matricula} no cuenta con trámites activos ni concluidos en el origen seleccionado.", 'warning');
            }

            $avisos = [];
            if ($certEntregado) $avisos[] = "Finalizó el trámite de Certificado.";
            if ($titEntregado)  $avisos[] = "Finalizó el trámite de Título/Grado.";
            responderAlerta("Matrícula {$matricula}: " . implode(' ', $avisos), 'info');
        }

        // ACCIÓN 2: AÑADIR MATRÍCULA A ACTIVOS
        if ($accion === 2) {
            if (function_exists('obten_sae') && $alumnoSae === null) {
                responderAlerta("La matrícula {$matricula} no existe en el padrón del SAE.", 'danger', 200, 'numeco');
            }

            $fregistro = date('Y-m-d');
            $mensajes  = [];

            if ($db === 1 || $db === 3) {
                $stmtChk = mysqli_prepare($conectID, "SELECT 1 FROM certificadosactivo WHERE matricula = ? LIMIT 1");
                mysqli_stmt_bind_param($stmtChk, "s", $matricula);
                mysqli_stmt_execute($stmtChk);
                $existe = (mysqli_fetch_assoc(mysqli_stmt_get_result($stmtChk)) !== null);
                mysqli_stmt_close($stmtChk);

                if ($existe) {
                    $mensajes[] = '<li class="text-warning">La matrícula <strong>' . $esc($matricula) . '</strong> ya existe en Certificados activos.</li>';
                } else {
                    $sqlIns = "INSERT INTO certificadosactivo (matricula, no_oficio_recibido, no_oficio_envio, fecha_registro, fecha_envio, fecha_firma, fecha_recibido, fecha_entrega, duplicado, clic, cesp, cmae, cdoc, tipo_entrega, obs_entrega) VALUES (?, '', '', ?, '0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00', 'n', 'n', 'n', 'n', 'n', '', '')";
                    $stmtIns = mysqli_prepare($conectID, $sqlIns);
                    mysqli_stmt_bind_param($stmtIns, "ss", $matricula, $fregistro);
                    mysqli_stmt_execute($stmtIns);
                    mysqli_stmt_close($stmtIns);
                    $mensajes[] = '<li class="text-success">Se dio de alta satisfactoriamente en <strong>Certificados</strong> la matrícula <strong>' . $esc($matricula) . '</strong>.</li>';
                }
            }

            if ($db === 2 || $db === 3) {
                $stmtChk = mysqli_prepare($conectID, "SELECT 1 FROM titulosactivo WHERE matricula = ? LIMIT 1");
                mysqli_stmt_bind_param($stmtChk, "s", $matricula);
                mysqli_stmt_execute($stmtChk);
                $existe = (mysqli_fetch_assoc(mysqli_stmt_get_result($stmtChk)) !== null);
                mysqli_stmt_close($stmtChk);

                if ($existe) {
                    $mensajes[] = '<li class="text-warning">La matrícula <strong>' . $esc($matricula) . '</strong> ya existe en Títulos activos.</li>';
                } else {
                    $sqlIns = "INSERT INTO titulosactivo (matricula, no_oficio_recibido, no_oficio_envio, fecha_registro, fecha_envio, fecha_firma, fecha_recibido, fecha_entrega, cedula, tlic, tesp, tmae, tdoc, tipo_entrega, obs_entrega) VALUES (?, '', '', ?, '0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00', 'NO', 'n', 'n', 'n', 'n', '', '')";
                    $stmtIns = mysqli_prepare($conectID, $sqlIns);
                    mysqli_stmt_bind_param($stmtIns, "ss", $matricula, $fregistro);
                    mysqli_stmt_execute($stmtIns);
                    mysqli_stmt_close($stmtIns);
                    $mensajes[] = '<li class="text-success">Se dio de alta satisfactoriamente en <strong>Títulos</strong> la matrícula <strong>' . $esc($matricula) . '</strong>.</li>';
                }
            }
            ?>
            <div class="alert alert-light border">
              <h6 class="mb-2"><strong>Resultado de Alta — Matr&iacute;cula <?= $esc($matricula) ?></strong></h6>
              <?php if ($alumnoSae !== null): ?>
                <p class="small mb-2"><strong>Alumno(a):</strong> <?= $esc($alumnoSae['nombre']) ?> | <strong>Divisi&oacute;n:</strong> <?= $esc($alumnoSae['division']) ?> | <strong>Carrera:</strong> <?= $esc($alumnoSae['carrera']) ?></p>
              <?php endif; ?>
              <ul class="mb-0"><?= implode("\n", $mensajes) ?></ul>
            </div>
            <?php
            exit();
        }

        // ACCIÓN 3: FORMULARIO DE EDICIÓN INDIVIDUAL
        if ($accion === 3) {
            if ($db === 3) {
                responderAlerta('Para Editar solamente puede seleccionar Certificados o Títulos, no Ambos.', 'danger', 200, 'db');
            }

            if ($db === 1) {
                $ntipo = 'Certificado';
                $stmt  = mysqli_prepare($conectID, "SELECT duplicado AS dupced, no_oficio_envio, no_oficio_recibido, fecha_registro, fecha_envio, fecha_firma, fecha_recibido, fecha_entrega, clic AS lic, cesp AS esp, cmae AS mae, cdoc AS doc, tipo_entrega, obs_entrega FROM certificadosactivo WHERE matricula = ? LIMIT 1");
            } else {
                $ntipo = 'Título';
                $stmt  = mysqli_prepare($conectID, "SELECT cedula AS dupced, no_oficio_envio, no_oficio_recibido, fecha_registro, fecha_envio, fecha_firma, fecha_recibido, fecha_entrega, tlic AS lic, tesp AS esp, tmae AS mae, tdoc AS doc, tipo_entrega, obs_entrega FROM titulosactivo WHERE matricula = ? LIMIT 1");
            }

            mysqli_stmt_bind_param($stmt, "s", $matricula);
            mysqli_stmt_execute($stmt);
            $res = mysqli_stmt_get_result($stmt);
            $row = mysqli_fetch_assoc($res);
            mysqli_free_result($res);
            mysqli_stmt_close($stmt);

            if (!$row) {
                responderAlerta("Matrícula {$matricula} no encontrada en {$ntipo}s activos.", 'danger', 200, 'numeco');
            }

            $esSi = in_array(strtoupper((string)($row['dupced'] ?? '')), ['S', 'SI', '1'], true);
            $tipoEntregaActual = (string)($row['tipo_entrega'] ?? '');
            ?>
            <div class="card border-warning">
              <div class="card-header bg-warning text-dark text-center">
                <strong>Editar alumno(a) en <?= $esc($ntipo) ?> — Matr&iacute;cula: <?= $esc($matricula) ?></strong>
              </div>
              <div class="card-body">
                <?php if ($alumnoSae !== null): ?>
                  <p class="small mb-3"><strong>Alumno(a):</strong> <?= $esc($alumnoSae['nombre']) ?> | <strong>Divisi&oacute;n:</strong> <?= $esc($alumnoSae['division']) ?> | <strong>Carrera:</strong> <?= $esc($alumnoSae['carrera']) ?></p>
                <?php endif; ?>

                <form action="certit_info.php" method="POST" id="formEditarCertit" novalidate>
                  <input type="hidden" name="csrf_token" value="<?= $csrfSeguro ?>">
                  <input type="hidden" name="modo" value="editar">
                  <input type="hidden" name="matricula" value="<?= $esc($matricula) ?>">
                  <input type="hidden" name="db" value="<?= $db ?>">

                  <div class="row g-3 mb-3">
                    <div class="md:col-6">
                      <label class="form-label">No. de Oficio de env&iacute;o</label>
                      <input type="text" class="form-control" name="noficio_envio" maxlength="20" value="<?= $esc((string)($row['no_oficio_envio'] ?? '')) ?>">
                    </div>
                    <div class="md:col-6">
                      <label class="form-label">No. de Oficio de recibido</label>
                      <input type="text" class="form-control" name="noficio_recibido" maxlength="20" value="<?= $esc((string)($row['no_oficio_recibido'] ?? '')) ?>">
                    </div>
                  </div>

                  <div class="mb-3">
                    <label class="form-label d-block"><?= ($db === 1) ? 'Duplicado:' : 'C&eacute;dula:' ?></label>
                    <div class="form-check form-check-inline">
                      <input class="form-check-input" type="radio" name="dupced" id="dupced_si" value="1" <?= $esSi ? 'checked' : '' ?>>
                      <label class="form-check-label" for="dupced_si">S&iacute;</label>
                    </div>
                    <div class="form-check form-check-inline">
                      <input class="form-check-input" type="radio" name="dupced" id="dupced_no" value="0" <?= !$esSi ? 'checked' : '' ?>>
                      <label class="form-check-label" for="dupced_no">No</label>
                    </div>
                  </div>

                  <div class="row g-3 mb-3">
                    <div class="md:col-3">
                      <label class="form-label">Fecha Env&iacute;o (aaaa-mm-dd)</label>
                      <input type="text" class="form-control" name="fenvio" maxlength="10" value="<?= $esc((string)($row['fecha_envio'] ?? '')) ?>">
                    </div>
                    <div class="md:col-3">
                      <label class="form-label">Fecha Firma (aaaa-mm-dd)</label>
                      <input type="text" class="form-control" name="ffirma" maxlength="10" value="<?= $esc((string)($row['fecha_firma'] ?? '')) ?>">
                    </div>
                    <div class="md:col-3">
                      <label class="form-label">Fecha Recibido (aaaa-mm-dd)</label>
                      <input type="text" class="form-control" name="frecibido" maxlength="10" value="<?= $esc((string)($row['fecha_recibido'] ?? '')) ?>">
                    </div>
                    <div class="md:col-3">
                      <label class="form-label">Fecha Entrega (aaaa-mm-dd)</label>
                      <input type="text" class="form-control" name="fentrega" maxlength="10" value="<?= $esc((string)($row['fecha_entrega'] ?? '')) ?>">
                    </div>
                  </div>

                  <div class="mb-3">
                    <label class="form-label d-block">Tipo de Entrega:</label>
                    <?php foreach (['anticipada' => 'Anticipada', 'normal' => 'Normal', 'extemporanea' => 'Extemporánea'] as $valTe => $lblTe): ?>
                      <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="tipoentrega" id="te_<?= $valTe ?>" value="<?= $valTe ?>" <?= ($tipoEntregaActual === $valTe) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="te_<?= $valTe ?>"><?= $esc($lblTe) ?></label>
                      </div>
                    <?php endforeach; ?>
                  </div>

                  <div class="mb-3">
                    <label class="form-label">Observaciones</label>
                    <input type="text" class="form-control" name="obsentrega" maxlength="200" value="<?= $esc((string)($row['obs_entrega'] ?? '')) ?>">
                  </div>

                  <div class="mb-4">
                    <label class="form-label d-block"><em>Documento Listo:</em></label>
                    <div class="form-check form-check-inline">
                      <input class="form-check-input" type="checkbox" name="lic" id="chk_lic" value="s" <?= (($row['lic'] ?? '') === 's') ? 'checked' : '' ?>>
                      <label class="form-check-label" for="chk_lic">Licenciatura</label>
                    </div>
                    <div class="form-check form-check-inline">
                      <input class="form-check-input" type="checkbox" name="esp" id="chk_esp" value="s" <?= (($row['esp'] ?? '') === 's') ? 'checked' : '' ?>>
                      <label class="form-check-label" for="chk_esp">Especializaci&oacute;n</label>
                    </div>
                    <div class="form-check form-check-inline">
                      <input class="form-check-input" type="checkbox" name="mae" id="chk_mae" value="s" <?= (($row['mae'] ?? '') === 's') ? 'checked' : '' ?>>
                      <label class="form-check-label" for="chk_mae">Maestr&iacute;a</label>
                    </div>
                    <div class="form-check form-check-inline">
                      <input class="form-check-input" type="checkbox" name="doc" id="chk_doc" value="s" <?= (($row['doc'] ?? '') === 's') ? 'checked' : '' ?>>
                      <label class="form-check-label" for="chk_doc">Doctorado</label>
                    </div>
                  </div>

                  <div class="text-center">
                    <button type="submit" class="btn-solid theme-success"><i class="bi bi-save"></i>&nbsp;Guardar cambios</button>
                  </div>
                </form>
              </div>
            </div>
            <?php
            exit();
        }

        // ACCIÓN 4: ELIMINAR DE ACTIVO Y PASAR A HISTÓRICO (CON TRANSACCIÓN)
        if ($accion === 4) {
            $fbaja    = date('Y-m-d');
            $mensajes = [];

            if ($db === 1 || $db === 3) {
                mysqli_begin_transaction($conectID);
                try {
                    $stmtSel = mysqli_prepare($conectID, "SELECT duplicado, no_oficio_envio, no_oficio_recibido, fecha_registro, fecha_envio, fecha_firma, fecha_recibido, fecha_entrega, clic, cesp, cmae, cdoc, tipo_entrega, obs_entrega FROM certificadosactivo WHERE matricula = ? LIMIT 1");
                    mysqli_stmt_bind_param($stmtSel, "s", $matricula);
                    mysqli_stmt_execute($stmtSel);
                    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtSel));
                    mysqli_stmt_close($stmtSel);

                    if (!$row) {
                        mysqli_rollback($conectID);
                        $mensajes[] = '<li class="text-warning">La matrícula <strong>' . $esc($matricula) . '</strong> no existe en Certificados activos.</li>';
                    } else {
                        $tipoEntrega = trim((string)($row['tipo_entrega'] ?? '')) !== '' ? (string)$row['tipo_entrega'] : 'normal';
                        $sqlIns = "INSERT INTO certificadoshistoria (matricula, duplicado, no_oficio_envio, fecha_registro, fecha_baja, fecha_envio, fecha_firma, fecha_recibido, fecha_entrega, clic, cesp, cmae, cdoc, tipo_entrega, obs_entrega, no_oficio_recibido) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                        $stmtIns = mysqli_prepare($conectID, $sqlIns);
                        mysqli_stmt_bind_param(
                            $stmtIns,
                            "ssssssssssssssss",
                            $matricula, $row['duplicado'], $row['no_oficio_envio'], $row['fecha_registro'], $fbaja,
                            $row['fecha_envio'], $row['fecha_firma'], $row['fecha_recibido'], $row['fecha_entrega'],
                            $row['clic'], $row['cesp'], $row['cmae'], $row['cdoc'], $tipoEntrega, $row['obs_entrega'], $row['no_oficio_recibido']
                        );
                        mysqli_stmt_execute($stmtIns);
                        mysqli_stmt_close($stmtIns);

                        $stmtDel = mysqli_prepare($conectID, "DELETE FROM certificadosactivo WHERE matricula = ?");
                        mysqli_stmt_bind_param($stmtDel, "s", $matricula);
                        mysqli_stmt_execute($stmtDel);
                        mysqli_stmt_close($stmtDel);

                        mysqli_commit($conectID);
                        $mensajes[] = '<li class="text-success">Se dio de baja satisfactoriamente en <strong>Certificados</strong> la matrícula <strong>' . $esc($matricula) . '</strong>.</li>';
                    }
                } catch (Throwable $e) {
                    mysqli_rollback($conectID);
                    throw $e;
                }
            }

            if ($db === 2 || $db === 3) {
                mysqli_begin_transaction($conectID);
                try {
                    $stmtSel = mysqli_prepare($conectID, "SELECT cedula, no_oficio_envio, no_oficio_recibido, fecha_registro, fecha_envio, fecha_firma, fecha_recibido, fecha_entrega, tlic, tesp, tmae, tdoc, tipo_entrega, obs_entrega FROM titulosactivo WHERE matricula = ? LIMIT 1");
                    mysqli_stmt_bind_param($stmtSel, "s", $matricula);
                    mysqli_stmt_execute($stmtSel);
                    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtSel));
                    mysqli_stmt_close($stmtSel);

                    if (!$row) {
                        mysqli_rollback($conectID);
                        $mensajes[] = '<li class="text-warning">La matrícula <strong>' . $esc($matricula) . '</strong> no existe en Títulos activos.</li>';
                    } else {
                        $tipoEntrega = trim((string)($row['tipo_entrega'] ?? '')) !== '' ? (string)$row['tipo_entrega'] : 'normal';
                        $sqlIns = "INSERT INTO tituloshistoria (matricula, cedula, no_oficio_recibido, no_oficio_envio, fecha_registro, fecha_baja, fecha_envio, fecha_firma, fecha_recibido, fecha_entrega, tlic, tesp, tmae, tdoc, tipo_entrega, obs_entrega) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                        $stmtIns = mysqli_prepare($conectID, $sqlIns);
                        mysqli_stmt_bind_param(
                            $stmtIns,
                            "ssssssssssssssss",
                            $matricula, $row['cedula'], $row['no_oficio_recibido'], $row['no_oficio_envio'], $row['fecha_registro'], $fbaja,
                            $row['fecha_envio'], $row['fecha_firma'], $row['fecha_recibido'], $row['fecha_entrega'],
                            $row['tlic'], $row['tesp'], $row['tmae'], $row['tdoc'], $tipoEntrega, $row['obs_entrega']
                        );
                        mysqli_stmt_execute($stmtIns);
                        mysqli_stmt_close($stmtIns);

                        $stmtDel = mysqli_prepare($conectID, "DELETE FROM titulosactivo WHERE matricula = ?");
                        mysqli_stmt_bind_param($stmtDel, "s", $matricula);
                        mysqli_stmt_execute($stmtDel);
                        mysqli_stmt_close($stmtDel);

                        mysqli_commit($conectID);
                        $mensajes[] = '<li class="text-success">Se dio de baja satisfactoriamente en <strong>Títulos</strong> la matrícula <strong>' . $esc($matricula) . '</strong>.</li>';
                    }
                } catch (Throwable $e) {
                    mysqli_rollback($conectID);
                    throw $e;
                }
            }
            ?>
            <div class="alert alert-light border">
              <h6 class="mb-2"><strong>Resultado de Baja a Hist&oacute;rico — Matr&iacute;cula <?= $esc($matricula) ?></strong></h6>
              <ul class="mb-0"><?= implode("\n", $mensajes) ?></ul>
            </div>
            <?php
            exit();
        }
    }

    // =========================================================================
    // MODO 2: GUARDAR CAMBIOS DE EDICIÓN INDIVIDUAL (haseditartitulo)
    // =========================================================================
    if ($modo === 'editar') {
        $matricula       = trim((string)($_POST['matricula'] ?? ''));
        $db              = (int)($_POST['db'] ?? 0);
        $noficioEnvio    = trim((string)($_POST['noficio_envio'] ?? ''));
        $noficioRecibido = trim((string)($_POST['noficio_recibido'] ?? ''));
        $dupcedVal       = ((string)($_POST['dupced'] ?? '0') === '1');
        $fenvioRaw       = trim((string)($_POST['fenvio'] ?? ''));
        $ffirmaRaw       = trim((string)($_POST['ffirma'] ?? ''));
        $frecibidoRaw    = trim((string)($_POST['frecibido'] ?? ''));
        $fentregaRaw     = trim((string)($_POST['fentrega'] ?? ''));
        $tipoEntrega     = trim((string)($_POST['tipoentrega'] ?? ''));
        $obsEntrega      = trim((string)($_POST['obsentrega'] ?? ''));
        $lic             = (($_POST['lic'] ?? '') === 's') ? 's' : 'n';
        $esp             = (($_POST['esp'] ?? '') === 's') ? 's' : 'n';
        $mae             = (($_POST['mae'] ?? '') === 's') ? 's' : 'n';
        $doc             = (($_POST['doc'] ?? '') === 's') ? 's' : 'n';

        if (!esMatriculaValida($matricula) || !in_array($db, [1, 2], true)) {
            responderAlerta('Parámetros inválidos para actualizar el registro.');
        }

        $validarCampoFecha = static function (string $valor, string $campo, string $etiqueta): string {
            if ($valor === '' || $valor === '0000-00-00') {
                return '0000-00-00';
            }
            $norm = normalizarFecha($valor);
            if ($norm === null) {
                responderAlerta("El formato de {$etiqueta} debe ser aaaa-mm-dd.", 'danger', 200, $campo);
            }
            return $norm;
        };

        $fenvio    = $validarCampoFecha($fenvioRaw, 'fenvio', 'Fecha de Envío');
        $ffirma    = $validarCampoFecha($ffirmaRaw, 'ffirma', 'Fecha de Firma');
        $frecibido = $validarCampoFecha($frecibidoRaw, 'frecibido', 'Fecha de Recibido');
        $fentrega  = $validarCampoFecha($fentregaRaw, 'fentrega', 'Fecha de Entrega');

        if ($tipoEntrega !== '' && !in_array($tipoEntrega, ['anticipada', 'normal', 'extemporanea'], true)) {
            responderAlerta('Tipo de entrega no válido.');
        }

        if ($tipoEntrega === 'extemporanea' && $obsEntrega === '') {
            responderAlerta('Por favor, escriba la observación para la entrega extemporánea.', 'danger', 200, 'obsentrega');
        }

        header('Content-Type: text/html; charset=UTF-8');
        if ($db === 1) {
            $duplicado = $dupcedVal ? 's' : 'n';
            $sql = "UPDATE certificadosactivo SET duplicado = ?, no_oficio_envio = ?, no_oficio_recibido = ?, fecha_envio = ?, fecha_firma = ?, fecha_recibido = ?, fecha_entrega = ?, clic = ?, cesp = ?, cmae = ?, cdoc = ?, tipo_entrega = ?, obs_entrega = ? WHERE matricula = ?";
            $stmt = mysqli_prepare($conectID, $sql);
            mysqli_stmt_bind_param(
                $stmt,
                "ssssssssssssss",
                $duplicado, $noficioEnvio, $noficioRecibido, $fenvio, $ffirma, $frecibido, $fentrega,
                $lic, $esp, $mae, $doc, $tipoEntrega, $obsEntrega, $matricula
            );
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            responderAlerta("Se actualizaron correctamente los datos de Certificado para la matrícula {$matricula}.", 'success');
        } else {
            $cedula = $dupcedVal ? 'SI' : 'NO';
            $sql = "UPDATE titulosactivo SET cedula = ?, no_oficio_envio = ?, no_oficio_recibido = ?, fecha_envio = ?, fecha_firma = ?, fecha_recibido = ?, fecha_entrega = ?, tlic = ?, tesp = ?, tmae = ?, tdoc = ?, tipo_entrega = ?, obs_entrega = ? WHERE matricula = ?";
            $stmt = mysqli_prepare($conectID, $sql);
            mysqli_stmt_bind_param(
                $stmt,
                "ssssssssssssss",
                $cedula, $noficioEnvio, $noficioRecibido, $fenvio, $ffirma, $frecibido, $fentrega,
                $lic, $esp, $mae, $doc, $tipoEntrega, $obsEntrega, $matricula
            );
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            responderAlerta("Se actualizaron correctamente los datos de Título/Grado para la matrícula {$matricula}.", 'success');
        }
    }

    // =========================================================================
    // MODO 3: CONSULTA DE HISTÓRICO POR MATRÍCULA (hasmatriculah)
    // =========================================================================
    if ($modo === 'historico') {
        $matricula = trim((string)($_POST['numeco'] ?? ''));
        $db        = (int)($_POST['db'] ?? 0);

        if ($matricula === '') {
            responderAlerta('Favor de ingresar la Matrícula para consultar el histórico.', 'danger', 200, 'numeco');
        }
        if (!esMatriculaValida($matricula)) {
            responderAlerta('La Matrícula debe contener únicamente entre 6 y 12 dígitos numéricos.', 'danger', 200, 'numeco');
        }
        if (!in_array($db, [1, 2, 3], true)) {
            responderAlerta('Favor de seleccionar el Origen de los datos (Certificados, Títulos o Ambos).', 'danger', 200, 'db');
        }

        header('Content-Type: text/html; charset=UTF-8');
        $alumnoSae   = obtenerDatosAlumnoSae($matricula);
        $histCerRows = [];
        $histTitRows = [];

        if ($db === 1 || $db === 3) {
            $stmt = mysqli_prepare($conectID, "SELECT duplicado, no_oficio_envio, no_oficio_recibido, fecha_registro, fecha_baja, fecha_envio, fecha_firma, fecha_recibido, fecha_entrega, clic, cesp, cmae, cdoc, tipo_entrega, obs_entrega FROM certificadoshistoria WHERE matricula = ?");
            mysqli_stmt_bind_param($stmt, "s", $matricula);
            mysqli_stmt_execute($stmt);
            $res = mysqli_stmt_get_result($stmt);
            while ($r = mysqli_fetch_assoc($res)) {
                $histCerRows[] = $r;
            }
            mysqli_free_result($res);
            mysqli_stmt_close($stmt);
        }

        if ($db === 2 || $db === 3) {
            $stmt = mysqli_prepare($conectID, "SELECT cedula, no_oficio_envio, no_oficio_recibido, fecha_registro, fecha_baja, fecha_envio, fecha_firma, fecha_recibido, fecha_entrega, tlic, tesp, tmae, tdoc, tipo_entrega, obs_entrega FROM tituloshistoria WHERE matricula = ?");
            mysqli_stmt_bind_param($stmt, "s", $matricula);
            mysqli_stmt_execute($stmt);
            $res = mysqli_stmt_get_result($stmt);
            while ($r = mysqli_fetch_assoc($res)) {
                $histTitRows[] = $r;
            }
            mysqli_free_result($res);
            mysqli_stmt_close($stmt);
        }

        if (empty($histCerRows) && empty($histTitRows)) {
            responderAlerta("Matrícula {$matricula} no encontrada en los registros históricos seleccionados.", 'warning');
        }
        ?>
        <div class="card border-secondary">
          <div class="card-header bg-secondary text-white text-center">
            <strong>Consulta Hist&oacute;rico de Alumno(a) — Matr&iacute;cula: <?= $esc($matricula) ?></strong>
          </div>
          <div class="card-body">
            <?php if ($alumnoSae !== null): ?>
              <p class="mb-1"><strong>Nombre:</strong> <?= $esc($alumnoSae['nombre']) ?></p>
              <p class="mb-1"><strong>Divisi&oacute;n:</strong> <?= $esc($alumnoSae['division']) ?></p>
              <p class="mb-3"><strong>Carrera:</strong> <?= $esc($alumnoSae['carrera']) ?></p>
            <?php endif; ?>

            <?php foreach ($histCerRows as $idx => $r): ?>
              <?php
              $grados = [];
              if (($r['clic'] ?? '') === 's') $grados[] = 'Licenciatura';
              if (($r['cesp'] ?? '') === 's') $grados[] = 'Especialización';
              if (($r['cmae'] ?? '') === 's') $grados[] = 'Maestría';
              if (($r['cdoc'] ?? '') === 's') $grados[] = 'Doctorado';
              $dupTxt = in_array(strtoupper((string)($r['duplicado'] ?? '')), ['S', 'SI', '1'], true) ? 'Sí' : 'No';
              ?>
              <div class="border rounded p-3 mb-3 bg-light">
                <h6 class="text-primary"><strong>Hist&oacute;rico de Certificado #<?= $idx + 1 ?></strong></h6>
                <div class="row">
                  <div class="md:col-4"><strong>Duplicado:</strong> <?= $dupTxt ?></div>
                  <div class="md:col-4"><strong>Oficio Env&iacute;o:</strong> <?= $esc((string)$r['no_oficio_envio']) ?></div>
                  <div class="md:col-4"><strong>Oficio Recibido:</strong> <?= $esc((string)$r['no_oficio_recibido']) ?></div>
                  <div class="md:col-4"><strong>Fecha Env&iacute;o:</strong> <?= $esc((string)$r['fecha_envio']) ?></div>
                  <div class="md:col-4"><strong>Fecha Firma:</strong> <?= $esc((string)$r['fecha_firma']) ?></div>
                  <div class="md:col-4"><strong>Fecha Recibido:</strong> <?= $esc((string)$r['fecha_recibido']) ?></div>
                  <div class="md:col-4"><strong>Fecha Entrega:</strong> <?= $esc((string)$r['fecha_entrega']) ?></div>
                  <div class="md:col-4"><strong>Fecha Baja:</strong> <?= $esc((string)$r['fecha_baja']) ?></div>
                  <div class="md:col-4"><strong>Tipo Entrega:</strong> <?= $esc((string)$r['tipo_entrega']) ?></div>
                  <div class="md:col-6"><strong>Documento(s):</strong> <?= $esc(implode(', ', $grados) ?: 'N/A') ?></div>
                  <div class="md:col-6"><strong>Observaciones:</strong> <?= $esc((string)$r['obs_entrega']) ?></div>
                </div>
              </div>
            <?php endforeach; ?>

            <?php foreach ($histTitRows as $idx => $r): ?>
              <?php
              $grados = [];
              if (($r['tlic'] ?? '') === 's') $grados[] = 'Licenciatura';
              if (($r['tesp'] ?? '') === 's') $grados[] = 'Especialización';
              if (($r['tmae'] ?? '') === 's') $grados[] = 'Maestría';
              if (($r['tdoc'] ?? '') === 's') $grados[] = 'Doctorado';
              $cedTxt = in_array(strtoupper((string)($r['cedula'] ?? '')), ['S', 'SI', '1'], true) ? 'Sí' : 'No';
              ?>
              <div class="border rounded p-3 mb-3 bg-light">
                <h6 class="text-success"><strong>Hist&oacute;rico de T&iacute;tulo / Grado #<?= $idx + 1 ?></strong></h6>
                <div class="row">
                  <div class="md:col-4"><strong>C&eacute;dula:</strong> <?= $cedTxt ?></div>
                  <div class="md:col-4"><strong>Oficio Env&iacute;o:</strong> <?= $esc((string)$r['no_oficio_envio']) ?></div>
                  <div class="md:col-4"><strong>Oficio Recibido:</strong> <?= $esc((string)$r['no_oficio_recibido']) ?></div>
                  <div class="md:col-4"><strong>Fecha Env&iacute;o:</strong> <?= $esc((string)$r['fecha_envio']) ?></div>
                  <div class="md:col-4"><strong>Fecha Firma:</strong> <?= $esc((string)$r['fecha_firma']) ?></div>
                  <div class="md:col-4"><strong>Fecha Recibido:</strong> <?= $esc((string)$r['fecha_recibido']) ?></div>
                  <div class="md:col-4"><strong>Fecha Entrega:</strong> <?= $esc((string)$r['fecha_entrega']) ?></div>
                  <div class="md:col-4"><strong>Fecha Baja:</strong> <?= $esc((string)$r['fecha_baja']) ?></div>
                  <div class="md:col-4"><strong>Tipo Entrega:</strong> <?= $esc((string)$r['tipo_entrega']) ?></div>
                  <div class="md:col-6"><strong>Documento(s):</strong> <?= $esc(implode(', ', $grados) ?: 'N/A') ?></div>
                  <div class="md:col-6"><strong>Observaciones:</strong> <?= $esc((string)$r['obs_entrega']) ?></div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
        <?php
        exit();
    }

    // =========================================================================
    // MODO 4: CARGA MASIVA MEDIANTE ARCHIVO TXT (archivo)
    // =========================================================================
    if ($modo !== 'archivo') {
        responderAlerta('Operación no reconocida.');
    }

    $db     = (int)($_POST['db'] ?? 0);
    $opcion = trim((string)($_POST['opcion'] ?? ''));
    $tipo   = trim((string)($_POST['tipo'] ?? ''));

    if (!isset($_FILES['userfile']) || !is_array($_FILES['userfile'])) {
        responderAlerta('Favor de seleccionar el archivo de texto (.txt) a subir.', 'danger', 200, 'userfile');
    }

    $errorSubida = (int)($_FILES['userfile']['error'] ?? UPLOAD_ERR_NO_FILE);
    if ($errorSubida === UPLOAD_ERR_NO_FILE) {
        responderAlerta('Favor de seleccionar el archivo de texto (.txt) a subir.', 'danger', 200, 'userfile');
    }
    if ($errorSubida !== UPLOAD_ERR_OK) {
        responderAlerta('Error al subir el archivo al servidor (Código: ' . $errorSubida . ').', 'danger', 200, 'userfile');
    }

    if (!in_array($db, [1, 2], true)) {
        responderAlerta('Favor de seleccionar el Tipo de archivo (Certificados o Títulos).', 'danger', 200, 'db');
    }

    if (!in_array($opcion, ['a', 'b', 'c'], true)) {
        responderAlerta('Favor de seleccionar el Contenido del archivo (opción a, b o c).', 'danger', 200, 'opcion');
    }

    if ($opcion === 'b' && !in_array($tipo, ['lic', 'esp', 'mae', 'doc'], true)) {
        responderAlerta('Para la opción b) debe especificar un Grado académico válido.', 'danger', 200, 'tipo');
    }

    $nombreOriginal = basename((string)($_FILES['userfile']['name'] ?? ''));
    if (!preg_match('/^[a-zA-Z0-9._-]+\.txt$/i', $nombreOriginal)) {
        responderAlerta('Nombre de archivo inválido. Use solo letras, números, guiones y extensión .txt.', 'danger', 200, 'userfile');
    }

    $tamanoArchivo = (int)($_FILES['userfile']['size'] ?? 0);
    if ($tamanoArchivo <= 0 || $tamanoArchivo > 30000) {
        responderAlerta('El archivo está vacío o excede el límite permitido de 30,000 bytes.', 'danger', 200, 'userfile');
    }

    $tmpName = (string)($_FILES['userfile']['tmp_name'] ?? '');
    if ($tmpName === '' || !is_uploaded_file($tmpName)) {
        responderAlerta('Archivo temporal no válido.', 'danger', 200, 'userfile');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = (string)$finfo->file($tmpName);
    if (!in_array($mime, ['text/plain', 'application/octet-stream', 'text/csv', 'text/tab-separated-values'], true)) {
        responderAlerta('El contenido del archivo no corresponde a texto plano válido.', 'danger', 200, 'userfile');
    }

    $rutaTemporal = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'cse_certit_' . bin2hex(random_bytes(16)) . '.txt';
    if (!move_uploaded_file($tmpName, $rutaTemporal)) {
        responderAlerta('No fue posible almacenar temporalmente el archivo en el servidor.', 'danger', 500);
    }

    $handle = fopen($rutaTemporal, 'rb');
    if ($handle === false) {
        throw new RuntimeException('No se pudo abrir el archivo cargado para lectura.');
    }

    $logs        = [];
    $exitos      = 0;
    $errores     = 0;
    $etiquetaDb  = ($db === 1) ? 'Certificados' : 'Títulos';
    $numeroLinea = 0;

    while (($linea = fgets($handle, 4096)) !== false) {
        $numeroLinea++;
        $lineaLimpia = rtrim($linea, "\r\n");
        if (trim($lineaLimpia) === '') {
            continue;
        }

        if ($numeroLinea === 1) {
            $lineaLimpia = preg_replace('/^\xEF\xBB\xBF/', '', $lineaLimpia) ?? $lineaLimpia;
        }

        $columnas  = explode("\t", $lineaLimpia);
        $matricula = trim((string)($columnas[0] ?? ''));

        if (!esMatriculaValida($matricula)) {
            $errores++;
            $logs[] = '<li class="text-danger">Línea ' . $numeroLinea . ': Matrícula inválida (<code>' . $esc($matricula) . '</code>).</li>';
            continue;
        }

        // OPCIÓN C: BAJA DE ACTIVO Y PASO A HISTÓRICO (CON TRANSACCIÓN)
        if ($opcion === 'c') {
            $fentregaRaw = trim((string)($columnas[1] ?? ''));
            $fentrega    = normalizarFecha($fentregaRaw);

            if ($fentrega === null) {
                $errores++;
                $logs[] = '<li class="text-danger">Línea ' . $numeroLinea . ' (Matrícula ' . $esc($matricula) . '): Fecha de entrega inválida (<code>' . $esc($fentregaRaw) . '</code>).</li>';
                continue;
            }

            mysqli_begin_transaction($conectID);
            try {
                if ($db === 1) {
                    $stmtSel = mysqli_prepare($conectID, "SELECT duplicado, no_oficio_envio, no_oficio_recibido, fecha_registro, fecha_envio, fecha_firma, fecha_recibido, clic, cesp, cmae, cdoc, tipo_entrega, obs_entrega FROM certificadosactivo WHERE matricula = ? LIMIT 1");
                    mysqli_stmt_bind_param($stmtSel, "s", $matricula);
                    mysqli_stmt_execute($stmtSel);
                    $res = mysqli_stmt_get_result($stmtSel);
                    $row = mysqli_fetch_assoc($res);
                    mysqli_free_result($res);
                    mysqli_stmt_close($stmtSel);

                    if (!$row) {
                        mysqli_rollback($conectID);
                        $errores++;
                        $logs[] = '<li class="text-warning">Matrícula <strong>' . $esc($matricula) . '</strong>: No existe en Certificados activos.</li>';
                        continue;
                    }

                    $fbaja       = date('Y-m-d');
                    $tipoEntrega = trim((string)($row['tipo_entrega'] ?? '')) !== '' ? (string)$row['tipo_entrega'] : 'normal';

                    $sqlIns = "INSERT INTO certificadoshistoria (matricula, duplicado, no_oficio_envio, fecha_registro, fecha_baja, fecha_envio, fecha_firma, fecha_recibido, fecha_entrega, clic, cesp, cmae, cdoc, tipo_entrega, obs_entrega, no_oficio_recibido) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                    $stmtIns = mysqli_prepare($conectID, $sqlIns);
                    mysqli_stmt_bind_param(
                        $stmtIns,
                        "ssssssssssssssss",
                        $matricula, $row['duplicado'], $row['no_oficio_envio'], $row['fecha_registro'], $fbaja,
                        $row['fecha_envio'], $row['fecha_firma'], $row['fecha_recibido'], $fentrega,
                        $row['clic'], $row['cesp'], $row['cmae'], $row['cdoc'], $tipoEntrega, $row['obs_entrega'], $row['no_oficio_recibido']
                    );
                    mysqli_stmt_execute($stmtIns);
                    mysqli_stmt_close($stmtIns);

                    $stmtDel = mysqli_prepare($conectID, "DELETE FROM certificadosactivo WHERE matricula = ?");
                    mysqli_stmt_bind_param($stmtDel, "s", $matricula);
                    mysqli_stmt_execute($stmtDel);
                    mysqli_stmt_close($stmtDel);
                } else {
                    $stmtSel = mysqli_prepare($conectID, "SELECT cedula, no_oficio_envio, no_oficio_recibido, fecha_registro, fecha_envio, fecha_firma, fecha_recibido, tlic, tesp, tmae, tdoc, tipo_entrega, obs_entrega FROM titulosactivo WHERE matricula = ? LIMIT 1");
                    mysqli_stmt_bind_param($stmtSel, "s", $matricula);
                    mysqli_stmt_execute($stmtSel);
                    $res = mysqli_stmt_get_result($stmtSel);
                    $row = mysqli_fetch_assoc($res);
                    mysqli_free_result($res);
                    mysqli_stmt_close($stmtSel);

                    if (!$row) {
                        mysqli_rollback($conectID);
                        $errores++;
                        $logs[] = '<li class="text-warning">Matrícula <strong>' . $esc($matricula) . '</strong>: No existe en Títulos activos.</li>';
                        continue;
                    }

                    $fbaja       = date('Y-m-d');
                    $tipoEntrega = trim((string)($row['tipo_entrega'] ?? '')) !== '' ? (string)$row['tipo_entrega'] : 'normal';

                    $sqlIns = "INSERT INTO tituloshistoria (matricula, cedula, no_oficio_recibido, no_oficio_envio, fecha_registro, fecha_baja, fecha_envio, fecha_firma, fecha_recibido, fecha_entrega, tlic, tesp, tmae, tdoc, tipo_entrega, obs_entrega) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                    $stmtIns = mysqli_prepare($conectID, $sqlIns);
                    mysqli_stmt_bind_param(
                        $stmtIns,
                        "ssssssssssssssss",
                        $matricula, $row['cedula'], $row['no_oficio_recibido'], $row['no_oficio_envio'], $row['fecha_registro'], $fbaja,
                        $row['fecha_envio'], $row['fecha_firma'], $row['fecha_recibido'], $fentrega,
                        $row['tlic'], $row['tesp'], $row['tmae'], $row['tdoc'], $tipoEntrega, $row['obs_entrega']
                    );
                    mysqli_stmt_execute($stmtIns);
                    mysqli_stmt_close($stmtIns);

                    $stmtDel = mysqli_prepare($conectID, "DELETE FROM titulosactivo WHERE matricula = ?");
                    mysqli_stmt_bind_param($stmtDel, "s", $matricula);
                    mysqli_stmt_execute($stmtDel);
                    mysqli_stmt_close($stmtDel);
                }

                mysqli_commit($conectID);
                $exitos++;
                $logs[] = '<li class="text-success">Se dio de baja satisfactoriamente en ' . $esc($etiquetaDb) . ' la matrícula <strong>' . $esc($matricula) . '</strong>.</li>';
            } catch (Throwable $txError) {
                mysqli_rollback($conectID);
                error_log('Error transacción certit_info (opción c): ' . $txError->getMessage());
                $errores++;
                $logs[] = '<li class="text-danger">Error al transferir a histórico la matrícula <strong>' . $esc($matricula) . '</strong>.</li>';
            }

            continue;
        }

        // OPCIONES A Y B: ALTA O ACTUALIZACIÓN EN TABLAS ACTIVAS
        $tablaActiva = ($db === 1) ? 'certificadosactivo' : 'titulosactivo';
        $fregistro   = date('Y-m-d');
        $tipoEntrega = '';
        $obsEntrega  = '';

        $stmtCheck = mysqli_prepare($conectID, "SELECT 1 FROM {$tablaActiva} WHERE matricula = ? LIMIT 1");
        mysqli_stmt_bind_param($stmtCheck, "s", $matricula);
        mysqli_stmt_execute($stmtCheck);
        $resCheck = mysqli_stmt_get_result($stmtCheck);
        $existe   = (mysqli_fetch_assoc($resCheck) !== null);
        mysqli_free_result($resCheck);
        mysqli_stmt_close($stmtCheck);

        if ($db === 1) {
            if ($opcion === 'a') {
                $noficioEnvio = trim((string)($columnas[1] ?? ''));
                $fenvio       = normalizarFecha((string)($columnas[2] ?? ''));

                if ($noficioEnvio === '' || $fenvio === null) {
                    $errores++;
                    $logs[] = '<li class="text-danger">Línea ' . $numeroLinea . ' (Matrícula ' . $esc($matricula) . '): Oficio o fecha de envío inválidos.</li>';
                    continue;
                }

                if (!$existe) {
                    $sql = "INSERT INTO certificadosactivo (matricula, no_oficio_envio, no_oficio_recibido, fecha_registro, fecha_envio, clic, cesp, cmae, cdoc) VALUES (?, ?, '', ?, ?, 'n', 'n', 'n', 'n')";
                    $stmt = mysqli_prepare($conectID, $sql);
                    mysqli_stmt_bind_param($stmt, "ssss", $matricula, $noficioEnvio, $fregistro, $fenvio);
                    mysqli_stmt_execute($stmt);
                    mysqli_stmt_close($stmt);

                    $exitos++;
                    $logs[] = '<li class="text-success">AGREGADA matrícula <strong>' . $esc($matricula) . '</strong> en Certificados.</li>';
                } else {
                    $sql = "UPDATE certificadosactivo SET no_oficio_envio = ?, fecha_envio = ?, tipo_entrega = ?, obs_entrega = ? WHERE matricula = ?";
                    $stmt = mysqli_prepare($conectID, $sql);
                    mysqli_stmt_bind_param($stmt, "sssss", $noficioEnvio, $fenvio, $tipoEntrega, $obsEntrega, $matricula);
                    mysqli_stmt_execute($stmt);
                    mysqli_stmt_close($stmt);

                    $exitos++;
                    $logs[] = '<li class="text-primary">ACTUALIZADA matrícula <strong>' . $esc($matricula) . '</strong> en Certificados.</li>';
                }
            } else {
                $frecibido       = normalizarFecha((string)($columnas[1] ?? ''));
                $noficioRecibido = trim((string)($columnas[2] ?? ''));

                if ($frecibido === null || $noficioRecibido === '') {
                    $errores++;
                    $logs[] = '<li class="text-danger">Línea ' . $numeroLinea . ' (Matrícula ' . $esc($matricula) . '): Fecha u oficio de recibido inválidos.</li>';
                    continue;
                }

                if (!$existe) {
                    $errores++;
                    $logs[] = '<li class="text-warning">Línea ' . $numeroLinea . ': La matrícula <strong>' . $esc($matricula) . '</strong> no existe previamente en Certificados para registrar recepción.</li>';
                    continue;
                }

                $clic = ($tipo === 'lic') ? 's' : 'n';
                $cesp = ($tipo === 'esp') ? 's' : 'n';
                $cmae = ($tipo === 'mae') ? 's' : 'n';
                $cdoc = ($tipo === 'doc') ? 's' : 'n';

                $sql = "UPDATE certificadosactivo SET no_oficio_recibido = ?, fecha_recibido = ?, clic = ?, cesp = ?, cmae = ?, cdoc = ?, tipo_entrega = ?, obs_entrega = ? WHERE matricula = ?";
                $stmt = mysqli_prepare($conectID, $sql);
                mysqli_stmt_bind_param($stmt, "sssssssss", $noficioRecibido, $frecibido, $clic, $cesp, $cmae, $cdoc, $tipoEntrega, $obsEntrega, $matricula);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);

                $exitos++;
                $logs[] = '<li class="text-primary">ACTUALIZADA recepción de matrícula <strong>' . $esc($matricula) . '</strong> en Certificados.</li>';
            }
        } else {
            if ($opcion === 'a') {
                $cedula       = trim((string)($columnas[1] ?? ''));
                $noficioEnvio = trim((string)($columnas[2] ?? ''));
                $fenvio       = normalizarFecha((string)($columnas[3] ?? ''));
                $ffirma       = normalizarFecha((string)($columnas[4] ?? ''));

                if ($noficioEnvio === '' || $fenvio === null || $ffirma === null) {
                    $errores++;
                    $logs[] = '<li class="text-danger">Línea ' . $numeroLinea . ' (Matrícula ' . $esc($matricula) . '): Datos de oficio, fecha de envío o fecha de firma inválidos.</li>';
                    continue;
                }

                if (!$existe) {
                    $sql = "INSERT INTO titulosactivo (matricula, cedula, no_oficio_envio, no_oficio_recibido, fecha_registro, fecha_envio, fecha_firma, tlic, tesp, tmae, tdoc) VALUES (?, ?, ?, '', ?, ?, ?, 'n', 'n', 'n', 'n')";
                    $stmt = mysqli_prepare($conectID, $sql);
                    mysqli_stmt_bind_param($stmt, "ssssss", $matricula, $cedula, $noficioEnvio, $fregistro, $fenvio, $ffirma);
                    mysqli_stmt_execute($stmt);
                    mysqli_stmt_close($stmt);

                    $exitos++;
                    $logs[] = '<li class="text-success">AGREGADA matrícula <strong>' . $esc($matricula) . '</strong> en Títulos.</li>';
                } else {
                    $sql = "UPDATE titulosactivo SET cedula = ?, no_oficio_envio = ?, fecha_envio = ?, fecha_firma = ?, tipo_entrega = ?, obs_entrega = ? WHERE matricula = ?";
                    $stmt = mysqli_prepare($conectID, $sql);
                    mysqli_stmt_bind_param($stmt, "sssssss", $cedula, $noficioEnvio, $fenvio, $ffirma, $tipoEntrega, $obsEntrega, $matricula);
                    mysqli_stmt_execute($stmt);
                    mysqli_stmt_close($stmt);

                    $exitos++;
                    $logs[] = '<li class="text-primary">ACTUALIZADA matrícula <strong>' . $esc($matricula) . '</strong> en Títulos.</li>';
                }
            } else {
                $frecibido       = normalizarFecha((string)($columnas[1] ?? ''));
                $noficioRecibido = trim((string)($columnas[2] ?? ''));

                if ($frecibido === null || $noficioRecibido === '') {
                    $errores++;
                    $logs[] = '<li class="text-danger">Línea ' . $numeroLinea . ' (Matrícula ' . $esc($matricula) . '): Fecha u oficio de recibido inválidos.</li>';
                    continue;
                }

                if (!$existe) {
                    $errores++;
                    $logs[] = '<li class="text-warning">Línea ' . $numeroLinea . ': La matrícula <strong>' . $esc($matricula) . '</strong> no existe previamente en Títulos para registrar recepción.</li>';
                    continue;
                }

                $tlic = ($tipo === 'lic') ? 's' : 'n';
                $tesp = ($tipo === 'esp') ? 's' : 'n';
                $tmae = ($tipo === 'mae') ? 's' : 'n';
                $tdoc = ($tipo === 'doc') ? 's' : 'n';

                $sql = "UPDATE titulosactivo SET no_oficio_recibido = ?, fecha_recibido = ?, tlic = ?, tesp = ?, tmae = ?, tdoc = ?, tipo_entrega = ?, obs_entrega = ? WHERE matricula = ?";
                $stmt = mysqli_prepare($conectID, $sql);
                mysqli_stmt_bind_param($stmt, "sssssssss", $noficioRecibido, $frecibido, $tlic, $tesp, $tmae, $tdoc, $tipoEntrega, $obsEntrega, $matricula);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);

                $exitos++;
                $logs[] = '<li class="text-primary">ACTUALIZADA recepción de matrícula <strong>' . $esc($matricula) . '</strong> en Títulos.</li>';
            }
        }
    }

    fclose($handle);

    header('Content-Type: text/html; charset=UTF-8');
    $claseResumen = ($errores === 0 && $exitos > 0) ? 'success' : (($exitos > 0) ? 'warning' : 'danger');
    ?>
    <div class="alert alert-<?= $claseResumen ?>" role="alert">
      <strong>Proceso finalizado para <?= $esc($etiquetaDb) ?> (Archivo: <?= $esc($nombreOriginal) ?>)</strong><br>
      Registros procesados correctamente: <strong><?= $exitos ?></strong> | Registros con observación/error: <strong><?= $errores ?></strong>
    </div>
    <?php if (!empty($logs)): ?>
      <ul class="list-unstyled text-start mt-3">
        <?= implode("\n", $logs) ?>
      </ul>
    <?php endif;

} catch (Throwable $e) {
    error_log('Error crítico en certit_info.php: ' . $e->getMessage());
    responderAlerta('Lo sentimos, ocurrió un error interno al procesar el archivo o la consulta. Por favor intente más tarde.', 'danger', 500);
} finally {
    if ($conectID instanceof mysqli) {
        mysqli_close($conectID);
    }
    if ($rutaTemporal !== '' && is_file($rutaTemporal)) {
        @unlink($rutaTemporal);
    }
}