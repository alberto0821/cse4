<?php
declare(strict_types=1);

require_once __DIR__ . '/conex/lib.php';
require_once __DIR__ . '/conex/cnnServTitulos.php';
require_once __DIR__ . '/conex/cnnServAlu.php';

iniciar_sesion_segura();
enviar_cabeceras_seguridad();

if (!headers_sent()) {
    header('Content-Type: text/html; charset=UTF-8');
}

/**
 * Consulta un registro por matrícula usando sentencias preparadas,
 * lista blanca estricta de tablas y columnas explícitas.
 */
function buscarPorMatricula(mysqli $conn, string $tabla, string $matricula): ?array
{
    $columnasPorTabla = [
        'certificadosactivo'   => 'clic, cesp, cmae, cdoc',
        'titulosactivo'        => 'tlic, tesp, tmae, tdoc',
        'certificadoshistoria' => '1 AS entregado',
        'tituloshistoria'      => '1 AS entregado',
    ];

    if (!isset($columnasPorTabla[$tabla])) {
        throw new InvalidArgumentException('Tabla no permitida.');
    }

    $columnas = $columnasPorTabla[$tabla];
    $stmt = mysqli_prepare($conn, "SELECT {$columnas} FROM `{$tabla}` WHERE matricula = ? LIMIT 1");

    try {
        // Se vincula como string ('s') tras validar /^\d{7,10}$/ para evitar integer overflow en sistemas de 32 bits
        mysqli_stmt_bind_param($stmt, 's', $matricula);
        mysqli_stmt_execute($stmt);
        $resultado = mysqli_stmt_get_result($stmt);
        $fila = $resultado ? mysqli_fetch_assoc($resultado) : null;
        if ($resultado instanceof mysqli_result) {
            mysqli_free_result($resultado);
        }
        return $fila ?: null;
    } finally {
        if ($stmt instanceof mysqli_stmt) {
            mysqli_stmt_close($stmt);
        }
    }
}

/**
 * Obtiene los datos del alumno desde SAE mediante consultas preparadas.
 */
function obten_sae(mysqli $conn2, string $matricula): array
{
    $default = 'No Disponible';
    $campos  = ['nombres', 'apellido_paterno', 'apellido_materno', 'division', 'carrera'];

    $sql = "
        SELECT 
            a.nombres,
            a.apellido_paterno,
            a.apellido_materno,
            d.abrev AS division,
            c.nombre AS carrera
        FROM (
            (SELECT 1 AS prioridad, nombres, apellido_paterno, apellido_materno, division, carrera
             FROM alumno
             WHERE matricula = ?
             LIMIT 1)
            UNION ALL
            (SELECT 2 AS prioridad, nombres, apellido_paterno, apellido_materno, division, carrera
             FROM alumno_pos
             WHERE matricula = ?
             LIMIT 1)
            ORDER BY prioridad ASC
            LIMIT 1
        ) AS a
        LEFT JOIN division d ON d.division = NULLIF(a.division, 0)
        LEFT JOIN carrera c ON c.carrera = NULLIF(a.carrera, 0)
    ";

    $stmt = $conn2->prepare($sql);

    try {
        $stmt->bind_param('ss', $matricula, $matricula);
        $stmt->execute();
        $result = $stmt->get_result();
        $row    = $result ? $result->fetch_assoc() : null;
        if ($result instanceof mysqli_result) {
            $result->free();
        }
    } finally {
        if ($stmt instanceof mysqli_stmt) {
            $stmt->close();
        }
    }

    $datos = [];
    foreach ($campos as $campo) {
        $datos[$campo] = trim((string)($row[$campo] ?? '')) ?: $default;
    }

    return $datos;
}

/**
 * Renderiza el fragmento HTML resultante.
 */
function renderizarPagina(string $contenidoRows): void
{
    echo $contenidoRows;
}

/**
 * Renderiza una vista de aviso o error junto con los horarios de atención.
 * (Clases de <div> conservadas intactas).
 */
function renderizarMensaje(string $mensaje): void
{
    $html = '<div align="center"><div class="md:d-flex flex-column mb-3">' . $mensaje . '
Le informamos que nuestro horario de atenci&oacute;n —&uacute;nicamente de manera presencial— es de lunes a viernes en d&iacute;as h&aacute;biles, de 10:00 a 13:30 y de 15:00 a 17:30 horas.
<div>&nbsp;</div>
En caso de dudas o aclaraciones, env&iacute;a un correo electr&oacute;nico con tu matr&iacute;cula, nombre completo, divisi&oacute;n y plan de estudios a: <div>&nbsp;</div><a class="theme-danger" href="mailto:secra@azc.uam.mx" target="_blank" rel="noopener noreferrer">secra@azc.uam.mx</a>
</div></div>
<div>&nbsp;</div>';
    renderizarPagina($html);
}

// 0. Validar método HTTP, origen AJAX, Token CSRF con helper de lib.php y Rate Limiting
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    renderizarMensaje('<div>&nbsp;</div><div align="center"><strong>ERROR:</strong> M&eacute;todo de solicitud no permitido.</div><div>&nbsp;</div>');
    exit;
}

$esAjax = strtolower((string)($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '')) === 'xmlhttprequest';
$secFetchSite = strtolower((string)($_SERVER['HTTP_SEC_FETCH_SITE'] ?? 'same-origin'));
if (!$esAjax || !in_array($secFetchSite, ['same-origin', 'same-site', 'none'], true)) {
    http_response_code(403);
    renderizarMensaje('<div>&nbsp;</div><div align="center"><strong>ERROR:</strong> Solicitud no autorizada.</div><div>&nbsp;</div>');
    exit;
}

$tokenRecibido = is_string($_POST['csrf_token'] ?? null)
    ? $_POST['csrf_token']
    : (is_string($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null) ? $_SERVER['HTTP_X_CSRF_TOKEN'] : null);

if (!verificar_csrf_token($tokenRecibido)) {
    http_response_code(403);
    renderizarMensaje('<div>&nbsp;</div><div align="center"><strong>ERROR:</strong> Token de seguridad inv&aacute;lido o expirado. Recarga la p&aacute;gina e int&eacute;ntalo nuevamente.</div><div>&nbsp;</div>');
    exit;
}

// Control de tasa (máximo 20 consultas por minuto por sesión)
$ahora = time();
$_SESSION['consultas_titulos'] = array_values(array_filter(
    is_array($_SESSION['consultas_titulos'] ?? null) ? $_SESSION['consultas_titulos'] : [],
    static fn($ts): bool => is_int($ts) && ($ahora - $ts) < 60
));
if (count($_SESSION['consultas_titulos']) >= 20) {
    http_response_code(429);
    header('Retry-After: 60');
    renderizarMensaje('<div>&nbsp;</div><div align="center"><strong>AVISO:</strong> Has realizado demasiadas consultas en poco tiempo. Espera un minuto e int&eacute;ntalo de nuevo.</div><div>&nbsp;</div>');
    exit;
}
$_SESSION['consultas_titulos'][] = $ahora;

// 1. Validar entrada estrictamente como matrícula numérica (7 a 10 dígitos, alineado con el frontend)
$matricula = trim((string)($_POST['matricula'] ?? ''));
if (!preg_match('/^\d{7,10}$/', $matricula)) {
    http_response_code(400);
    renderizarMensaje('<div>&nbsp;</div><div align="center"><strong>ERROR:</strong> Ingresa una matr&iacute;cula v&aacute;lida (solo d&iacute;gitos, de 7 a 10 caracteres).</div><div>&nbsp;</div>');
    exit;
}

$matriculaSegura = htmlspecialchars($matricula, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

// 2. Consultar base de datos de Títulos y liberar conexión lo antes posible
$certActivo    = null;
$titActivo     = null;
$certEntregado = false;
$titEntregado  = false;
$connectID     = null;

try {
    $connectID = crearConexionTit();
    if (!($connectID instanceof mysqli)) {
        throw new RuntimeException('No se pudo establecer conexión con Títulos.');
    }

    mysqli_set_charset($connectID, 'utf8mb4');

    $certActivo = buscarPorMatricula($connectID, 'certificadosactivo', $matricula);
    $titActivo  = buscarPorMatricula($connectID, 'titulosactivo', $matricula);

    if (!$certActivo && !$titActivo) {
        $certEntregado = (bool)buscarPorMatricula($connectID, 'certificadoshistoria', $matricula);
        $titEntregado  = (bool)buscarPorMatricula($connectID, 'tituloshistoria', $matricula);
    }
} catch (Throwable $e) {
    error_log('Error en seguimiento_inf (Títulos): ' . $e->getMessage());
    http_response_code(503);
    renderizarMensaje('<div>&nbsp;</div><div align="center"><strong>ERROR:</strong> Servicio temporalmente no disponible. Intenta m&aacute;s tarde.</div><div>&nbsp;</div>');
    exit;
} finally {
    if ($connectID instanceof mysqli) {
        mysqli_close($connectID);
    }
}

// 3. Procesar y renderizar respuesta
if ($certActivo || $titActivo) {
    $connectID2  = null;
    $datosAlumno = [
        'nombres'          => 'No Disponible',
        'apellido_paterno' => '',
        'apellido_materno' => '',
    ];

    try {
        $connectID2 = crearConexionAlu();
        if (!($connectID2 instanceof mysqli)) {
            throw new RuntimeException('No se pudo establecer conexión con Alumnos.');
        }
        mysqli_set_charset($connectID2, 'utf8mb4');
        $datosAlumno = obten_sae($connectID2, $matricula);
    } catch (Throwable $e) {
        error_log('Error en seguimiento_inf (SAE): ' . $e->getMessage());
    } finally {
        if ($connectID2 instanceof mysqli) {
            mysqli_close($connectID2);
        }
    }

    $nombreCrudo    = trim($datosAlumno['nombres'] . ' ' . $datosAlumno['apellido_paterno'] . ' ' . $datosAlumno['apellido_materno']);
    $nombreCompleto = htmlspecialchars($nombreCrudo, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

    $catalogoCertificados = [
        'clic' => 'Certificado de Licenciatura o Posgrado',
        'cesp' => 'Certificado de Especializaci&oacute;n',
        'cmae' => 'Certificado de Maestr&iacute;a',
        'cdoc' => 'Certificado de Doctorado',
    ];

    $certificadosListos = [];
    if ($certActivo) {
        foreach ($catalogoCertificados as $campo => $etiqueta) {
            if (strtolower(trim((string)($certActivo[$campo] ?? ''))) === 's') {
                $certificadosListos[] = $etiqueta;
            }
        }
    }

    $certificadoEnProceso = $certActivo && empty($certificadosListos);
    $tituloListo = $titActivo && in_array('s', [
        strtolower(trim((string)($titActivo['tlic'] ?? ''))),
        strtolower(trim((string)($titActivo['tesp'] ?? ''))),
        strtolower(trim((string)($titActivo['tmae'] ?? ''))),
        strtolower(trim((string)($titActivo['tdoc'] ?? ''))),
    ], true);
    $tituloEnProceso = $titActivo && !$tituloListo;

    ob_start();
    ?>
<div align="center"> Datos del Alumno(a): </div>
<div>&nbsp;</div>
<div align="center"> Matr&iacute;cula: <strong>
  <?= $matriculaSegura ?>
  </strong>
  <div>&nbsp;</div>
  Nombre: <strong>
  <?= $nombreCompleto ?>
  </strong> </div>
<div>&nbsp;</div>
<?php if ($certificadoEnProceso): ?>
<div class="col-12 texto-rojo" align="center">
  <h4><strong>Tu certificado a&uacute;n no est&aacute; disponible.</strong></h4>
</div>
<div>&nbsp;</div>
<div align="center">
  <div class="md:d-flex flex-column mb-3"> El proceso tarda 10 d&iacute;as h&aacute;biles a partir de que se admite tu solicitud, por lo que te invitamos a mantenerte al pendiente para saber cu&aacute;ndo pasar a recogerlo.
    <div>&nbsp;</div>
    En caso de dudas o aclaraciones, env&iacute;a un correo electr&oacute;nico con tu matr&iacute;cula, nombre completo, divisi&oacute;n y plan de estudios a:
    <div>&nbsp;</div>
    <a class="theme-danger" href="mailto:secra@azc.uam.mx" target="_blank" rel="noopener noreferrer">secra@azc.uam.mx</a></div>
</div>
<div>&nbsp;</div>
<?php endif; ?>
<?php if ($tituloEnProceso): ?>
<div class="col-12 texto-rojo" align="center">
  <h4><strong>Tu t&iacute;tulo o grado acad&eacute;mico sigue en tr&aacute;mite (plazo de 120 d&iacute;as h&aacute;biles).</strong></h4>
</div>
<div>&nbsp;</div>
<div align="center">
  <div class="md:d-flex flex-column mb-3"> Revisa esta p&aacute;gina m&aacute;s adelante para confirmar su recepci&oacute;n en la Secci&oacute;n de Registro Acad&eacute;mico de la Unidad Azcapotzalco.
    <div>&nbsp;</div>
En caso de dudas o aclaraciones, env&iacute;a un correo electr&oacute;nico con tu matr&iacute;cula, nombre completo, divisi&oacute;n y plan de estudios a: <div>&nbsp;</div><a class="theme-danger" href="mailto:secra@azc.uam.mx" target="_blank" rel="noopener noreferrer">secra@azc.uam.mx</a>
</div></div>
<div>&nbsp;</div>
<?php endif; ?>
<?php foreach ($certificadosListos as $certificado): ?>
<div class="col-12 texto-rojo" align="center">
  <h4><strong>Su
    <?= $certificado ?>
    ya est&aacute; disponible.</strong></h4>
</div>
<div>&nbsp;</div>
<div align="center">
  <div class="md:d-flex flex-column mb-3"> Rec&oacute;jalo en la Secci&oacute;n de Registro Acad&eacute;mico (Edificio T, planta baja) en d&iacute;as h&aacute;biles, de 10:00 a 13:30 y de 15:00 a 17:30 horas.
    <div>&nbsp;</div>
    Para agilizar su atenci&oacute;n, agende una cita en:
    <div>&nbsp;</div>
    <a class="theme-danger" href="mailto:secra@azc.uam.mx" target="_blank" rel="noopener noreferrer">secra@azc.uam.mx</a></div>
</div>
<div>&nbsp;</div>
<?php endforeach; ?>
<?php if ($tituloListo): ?>
<div class="col-12 texto-rojo" align="center">
  <h4><strong>Tu t&iacute;tulo o grado acad&eacute;mico ya est&aacute; disponible</strong></h4>
</div>
<div>&nbsp;</div>
<div align="left">
  <div class="md:d-flex flex-column mb-3"> Puedes recogerlo en la Secci&oacute;n de Registro Acad&eacute;mico (Coordinaci&oacute;n de Sistemas Escolares) en d&iacute;as h&aacute;biles, de 10:00 a 13:30 y de 15:00 a 17:30 horas.
    <div>&nbsp;</div>
    <ul>
      <li><strong>Cita previa (opcional):</strong> Para agilizar tu atenci&oacute;n, solic&iacute;tala en <a class="theme-danger" href="mailto:secra@azc.uam.mx" target="_blank" rel="noopener noreferrer">secra@azc.uam.mx</a> </li>
      <div>&nbsp;</div>
      <li><strong>Requisitos: </strong> Identificaci&oacute;n oficial, pluma de tinta negra y 3 fotograf&iacute;as (consulta las especificaciones en el punto 8 de la Gu&iacute;a de <a class="theme-danger" href="https://cse.azc.uam.mx/guias/guia_titulo_lic.pdf" target="_blank" rel="noopener noreferrer">Licenciatura</a> o de <a class="theme-danger" href="https://cse.azc.uam.mx/guias/guia_grado_acad.pdf" target="_blank" rel="noopener noreferrer">Posgrado</a>). </li>
      <div>&nbsp;</div>
      <li><strong>Acompa&ntilde;antes: </strong>Si deseas asistir acompa&ntilde;ado, solicita un c&oacute;digo de acceso con al menos 24 horas de anticipaci&oacute;n en <a class="theme-danger" href="mailto:angelicamg@azc.uam.mx" target="_blank" rel="noopener noreferrer">angelicamg@azc.uam.mx</a>, indicando el nombre de tus acompa&ntilde;antes, as&iacute; como la fecha y hora de tu visita. </li>
    </ul>
  </div>
</div>
<div>&nbsp;</div>
<?php endif; ?>
<?php
    renderizarPagina((string)ob_get_clean());
} else {
    $mensaje = match (true) {
        $certEntregado && $titEntregado => "<div class=\"col-12 texto-rojo\" align=\"center\"><h4><strong>AVISO:</strong></h4></div><div>&nbsp;</div><div align=\"center\"><div class=\"w-50\"> La matr&iacute;cula <strong>$matriculaSegura</strong> finaliz&oacute; los tr&aacute;mites de certificado y t&iacute;tulo.</div></div><div>&nbsp;</div>",
        $certEntregado => "<div class=\"col-12 texto-rojo\" align=\"center\"><h4><strong>AVISO:</strong></h4></div><div>&nbsp;</div><div align=\"center\"><div class=\"w-50\"> La matr&iacute;cula <strong>$matriculaSegura</strong> finaliz&oacute; el tr&aacute;mite de certificado.</div></div><div>&nbsp;</div>",
        $titEntregado => "<div class=\"col-12 texto-rojo\" align=\"center\"><h4><strong>AVISO:</strong></h4></div><div>&nbsp;</div><div align=\"center\"><div class=\"w-50\"> La matr&iacute;cula <strong>$matriculaSegura</strong> finaliz&oacute; el tr&aacute;mite de t&iacute;tulo.</div></div><div>&nbsp;</div>",
        default => "<div class=\"col-12 texto-rojo\" align=\"center\"><h4><strong>AVISO:</strong></h4></div><div>&nbsp;</div><div align=\"center\"><div class=\"w-50\"> La matr&iacute;cula <strong>$matriculaSegura</strong> no ha iniciado ning&uacute;n tr&aacute;mite de certificado o t&iacute;tulo.</div></div><div>&nbsp;</div>",
    };
    renderizarMensaje($mensaje);
}