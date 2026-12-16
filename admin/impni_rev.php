<?php
declare(strict_types=1);

// 1. Cargar librería ANTES de iniciar sesión para usar el mismo nombre de cookie (__Host-CSESESSID / CSESESSID)
require_once __DIR__ . "/../conex/lib.php";

iniciar_sesion_segura();
$cspNonce = obtener_csp_nonce();
enviar_cabeceras_seguridad($cspNonce);

// 2. Verificar sesión autenticada, consistencia de huella y permisos de menú
$sesionInfo   = verificar_sesion_cse(1, ['impni.php', 'impni_rev.php', 'imp_ni.php', 'imp_ni_rev.php'], true);
$menuAgrupado = $sesionInfo['menu'];

$esc             = static fn(string $texto): string => htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$csrfTokenRaw    = (string)($_SESSION['csrf_token'] ?? '');
$csrfTokenSeguro = $esc($csrfTokenRaw);
$nonceSeguro     = $esc($cspNonce);

$renderizarAviso = static function (
    string $mensajeHtml,
    string $tituloHtml = 'Aviso',
    bool $mostrarAgregar = false,
    string $matricula = '',
    string $detalleTecnico = ''
) use ($csrfTokenRaw, $csrfTokenSeguro, $esc, $menuAgrupado, $cspNonce, $nonceSeguro): never {
    echo pcse(1, 1, $csrfTokenRaw, $menuAgrupado, $cspNonce);
    ?>
<div class="contenido-int">
<div class="row justify-content-center" align="center">
<div class="subtitulo-rojo" align="center"><?= $tituloHtml ?></div>
<div class="row g-3" align="center">
  <div>&nbsp;</div>
  <div>&nbsp;</div>
  <div class="h4" align="center"><?= $mensajeHtml ?></div>
  <?php if ($detalleTecnico !== ''): ?>
  <div class="row" align="center">
    <div class="alert alert-warning d-inline-block text-start" role="alert" style="max-width: 720px; font-size: 0.9rem;">
      <strong>Detalle del diagn&oacute;stico:</strong> <?= $esc($detalleTecnico) ?>
    </div>
  </div>
  <?php endif; ?>
  <div>&nbsp;</div>
  <?php if ($mostrarAgregar): ?>
  <div class="row" align="center">
    <div class="sm:col-6 p-3 mx-auto">
      <a class="w-25 btn-solid theme-danger" role="button" href="impni.php">Regresar</a>
    </div>
    <div class="sm:col-6 p-3 mx-auto">
      <form action="impni_agr.php" name="actalum_agr" method="POST" id="actalum_agr">
        <input type="hidden" name="csrf_token" value="<?= $csrfTokenSeguro ?>">
        <input type="hidden" name="matri" value="<?= $esc($matricula) ?>" id="matri">
        <button type="submit" id="btnAgregarAlu" class="w-25 btn-solid theme-primary">Agregar Alumno (cambio de unidad, movilidad, postdoctorante)</button>
      </form>
    </div>
  </div>
  <?php else: ?>
  <div align="center">
    <a class="w-25 btn-solid theme-danger" role="button" href="impni.php">Regresar</a>
  </div>
  <?php endif; ?>
  <div>&nbsp;</div>
  <div>&nbsp;</div>
</div></div></div>
<?php
    if ($mostrarAgregar) {
        echo fcse(1, 1);
        ?>
<script nonce="<?= $nonceSeguro ?>">
document.addEventListener("DOMContentLoaded", function () {
  const formAgr = document.getElementById("actalum_agr");
  const btnAgr  = document.getElementById("btnAgregarAlu");
  if (formAgr) {
    formAgr.addEventListener("submit", function (e) {
      if (!window.confirm("¡¡¡Antes de agregarlo, revisa el estado del alumno en el SAE!!!")) {
        e.preventDefault();
        return;
      }
      if (btnAgr) btnAgr.disabled = true;
    });
  }
});
</script>
</body></html>
<?php
    } else {
        echo fcse(1, 0);
    }
    exit();
};

// 3. Validar método POST, origen, CSRF y matrícula
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Location: impni.php', true, 303);
    exit();
}

if (!verificar_origen_peticion()) {
    redirigir_salida_cse(1);
}

$csrfPost = is_string($_POST['csrf_token'] ?? null) ? $_POST['csrf_token'] : null;
if (!verificar_csrf_token($csrfPost)) {
    redirigir_salida_cse(1);
}

$eco = (int)($_SESSION['Economico'] ?? 0);
if ($eco <= 0) {
    redirigir_salida_cse(1);
}

$matricula = trim((string)($_POST['matricula'] ?? ''));
if (!preg_match('/^\d{6,12}$/', $matricula)) {
    $renderizarAviso('La matr&iacute;cula proporcionada no es v&aacute;lida.');
}

// 4. Conexiones seguras a BD con rastreo por etapa
require_once __DIR__ . "/../conex/cnnServEsc.php";
require_once __DIR__ . "/../conex/cnnServAlu.php";

$conectID  = null;
$conectID2 = null;
$stmt      = null;

$pasoBD     = 'Conexión inicial a Servicios Escolares';
$errorBDMsg = '';
$avisoSae   = '';

// Helper seguro para preparar consultas y mostrar el error real de MySQL si falla
$prepararStmt = static function (mysqli $db, string $sql): mysqli_stmt {
    $st = mysqli_prepare($db, $sql);
    if (!($st instanceof mysqli_stmt)) {
        $err = mysqli_error($db);
        throw new RuntimeException($err !== '' ? $err : 'Error desconocido al preparar la consulta SQL.');
    }
    return $st;
};

$fecha    = date('Y-m-d H:i:s');
$fechahoy = date('Y-m-d');
$revniv   = substr($matricula, 4, 1);
$revniv2  = substr($matricula, 0, 1);

$cuenta2     = 0;
$band_imp2   = 0;
$fechaimp    = '0';
$numrows11   = 0;
$numrows111  = 0;
$numrows1111 = 0;
$row11       = null;
$nss2        = '';
$tipo_cred   = 1;
$tipo_alu    = 1;

try {
    $conectID = crearConexionEsc();
    if (!($conectID instanceof mysqli)) {
        throw new RuntimeException('No se pudo establecer conexión con la base de datos de Servicios Escolares.');
    }
    mysqli_set_charset($conectID, 'utf8mb4');

    // 4.1 Consultar historial de impresiones válidas del alumno (compatible con MySQL 5.x y MariaDB 10.x)
    $pasoBD  = 'Consulta de historial de credenciales (cred_imp_reg)';
    $sqlHist = "SELECT t.id_cred_imp_reg,
                       t.band_imp,
                       t.impresion,
                       t.tipo,
                       IF(t.fecha_imp IS NOT NULL, DATE_FORMAT(t.fecha_imp, '%Y-%m-%d'), '0') AS fecha_imp2
                FROM cred_imp_reg AS t
                LEFT JOIN cred_tipo AS tipo ON t.tipo = tipo.id_cred_tipo_sol
                WHERE t.matricula = ?
                  AND (tipo.tipo IS NULL OR tipo.tipo NOT IN (50, 51, 52, 53, 54, 55, 56, 57, 58, 59))
                ORDER BY t.id_cred_imp_reg DESC";
    $stmt = $prepararStmt($conectID, $sqlHist);
    mysqli_stmt_bind_param($stmt, "s", $matricula);
    if (!mysqli_stmt_execute($stmt)) {
        throw new RuntimeException(mysqli_stmt_error($stmt));
    }
    $resHist = mysqli_stmt_get_result($stmt);
    if ($resHist instanceof mysqli_result) {
        $cuenta2 = mysqli_num_rows($resHist);
        if ($row33 = mysqli_fetch_assoc($resHist)) {
            $band_imp2 = (int)($row33['band_imp'] ?? 0);
            $fechaimp  = (string)($row33['fecha_imp2'] ?? '0');
        }
        mysqli_free_result($resHist);
    }
    mysqli_stmt_close($stmt);
    $stmt = null;

    if ($band_imp2 === 1 && $cuenta2 === 1) {
        $cuenta2--;
    }

    if ($fechaimp !== '0' && $fechaimp !== $fechahoy) {
        $cuenta2++;
    }

    if ($cuenta2 <= 1) {
        // 4.2 Buscar datos del alumno según tipo de matrícula
        if ($revniv2 === '9') {
            $pasoBD = 'Consulta de registro manual / invitado / postdoctorante (cred_reg_man)';
            $sqlMan = "SELECT alu.matricula, alu.nombre, alu.ap_pat, alu.ap_mat, alu.genero AS gen,
                              CONCAT(YEAR(alu.vigencia_ini) - 1800, IF(MONTH(alu.vigencia_ini) < 4, 1, IF(MONTH(alu.vigencia_ini) > 8, 4, 2))) AS trim_ing,
                              alu.divi, alu.tipo AS tipo_alu, 1 AS tipo_lis, alu.estado, alu.plan,
                              edo.descripcion, car.descripcion AS lic,
                              alu.vigencia_ini, alu.vigencia_fin, alu.fecha_nacimiento, alu.correo, alu.nacionalidad
                       FROM cred_reg_man AS alu
                       LEFT JOIN estado AS edo ON edo.estadoid = alu.estado
                       LEFT JOIN plan AS car ON alu.plan = car.planid
                       WHERE alu.matricula = ?
                       LIMIT 1";
            $stmt = $prepararStmt($conectID, $sqlMan);
            mysqli_stmt_bind_param($stmt, "s", $matricula);
            if (!mysqli_stmt_execute($stmt)) {
                throw new RuntimeException(mysqli_stmt_error($stmt));
            }
            $resMan = mysqli_stmt_get_result($stmt);
            if ($resMan instanceof mysqli_result) {
                if ($rowTmp = mysqli_fetch_assoc($resMan)) {
                    $row11       = $rowTmp;
                    $numrows1111 = 1;
                }
                mysqli_free_result($resMan);
            }
            mysqli_stmt_close($stmt);
            $stmt = null;
        } else {
            // Consultar en SAE (cnnServAlu.php) sin bloquear el respaldo en alumno_nix si SAE falla
            try {
                if (function_exists('crearConexionAlu')) {
                    $conectID2 = crearConexionAlu();
                }

                if ($conectID2 instanceof mysqli) {
                    mysqli_set_charset($conectID2, 'utf8mb4');
                    $tablaSae = ($revniv === '8') ? 'alumno_pos' : 'alumno';
                    $tipoMob  = ($revniv === '8') ? "90, 11" : "80, 2";

                    $sqlSae = "SELECT alu.matricula, alu.nombres AS nombre, alu.apellido_paterno AS ap_pat, alu.apellido_materno AS ap_mat,
                                      alu.sexo AS gen, alu.trimestre_ingreso AS trim_ing, alu.division AS divi,
                                      alu.estado_alumno AS estado, alu.carrera AS plan, 1 AS tipo_lis, edo.descripcion,
                                      STR_TO_DATE(IF(SUBSTRING(alu.rfc, 5, 2) <= '26', CONCAT('20', SUBSTRING(alu.rfc, 5, 6)), CONCAT('19', SUBSTRING(alu.rfc, 5, 6))), '%Y%m%d') AS fech_nac,
                                      IF(alu.nacionalidad = 0, 'MEX', 'EXT') AS nac,
                                      CONCAT('al', alu.matricula, '@azc.uam.mx') AS correop,
                                      IF(alu.division = 8, {$tipoMob}) AS tipo_alu,
                                      car.nombre AS lic
                               FROM {$tablaSae} AS alu
                               LEFT JOIN estado_alumno AS edo ON edo.estado_alumno = alu.estado_alumno
                               LEFT JOIN carrera AS car ON alu.carrera = car.carrera
                               WHERE alu.matricula = ?
                               LIMIT 1";
                    $stmt = $prepararStmt($conectID2, $sqlSae);
                    mysqli_stmt_bind_param($stmt, "s", $matricula);
                    if (!mysqli_stmt_execute($stmt)) {
                        throw new RuntimeException(mysqli_stmt_error($stmt));
                    }
                    $resSae = mysqli_stmt_get_result($stmt);
                    if ($resSae instanceof mysqli_result) {
                        if ($rowTmp = mysqli_fetch_assoc($resSae)) {
                            $row11     = $rowTmp;
                            $numrows11 = 1;
                        }
                        mysqli_free_result($resSae);
                    }
                    mysqli_stmt_close($stmt);
                    $stmt = null;
                } else {
                    $avisoSae = 'No hubo conexión con el servidor SAE; se buscó únicamente en el padrón local.';
                }
            } catch (Throwable $eSae) {
                error_log('Aviso SAE en impni_rev.php (' . $matricula . '): ' . $eSae->getMessage());
                $avisoSae = 'Error al consultar el SAE (' . $eSae->getMessage() . '); se buscó en el padrón local.';
                if ($stmt instanceof mysqli_stmt) {
                    mysqli_stmt_close($stmt);
                    $stmt = null;
                }
            }

            // Si no se encontró en SAE, buscar en alumno_nix
            if ($numrows11 === 0) {
                $pasoBD = 'Consulta de padrón de nuevo ingreso (alumno_nix)';
                $sqlNix = "SELECT alu.matricula, alu.nombre, alu.ap_pat, alu.ap_mat, alu.gen, alu.trim_ing, alu.divi,
                                  IF(SUBSTRING(alu.matricula, 5, 1) = '8', IF(alu.divi = 8, 90, 10), IF(alu.tipo_alu <> 1, alu.tipo_alu, IF(alu.divi = 8, 80, 1))) AS tipo_alu,
                                  alu.tipo_lis, alu.estado, alu.plan, edo.descripcion, car.descripcion AS lic,
                                  alu.fech_nac, COALESCE(NULLIF(TRIM(alu.correop2), ''), alu.correop) AS correop, alu.nac
                           FROM alumno_nix AS alu
                           LEFT JOIN estado AS edo ON edo.estadoid = alu.estado
                           LEFT JOIN plan AS car ON alu.plan = car.planid
                           WHERE alu.matricula = ?
                           LIMIT 1";
                $stmt = $prepararStmt($conectID, $sqlNix);
                mysqli_stmt_bind_param($stmt, "s", $matricula);
                if (!mysqli_stmt_execute($stmt)) {
                    throw new RuntimeException(mysqli_stmt_error($stmt));
                }
                $resNix = mysqli_stmt_get_result($stmt);
                if ($resNix instanceof mysqli_result) {
                    if ($rowTmp = mysqli_fetch_assoc($resNix)) {
                        $row11      = $rowTmp;
                        $numrows111 = 1;
                    }
                    mysqli_free_result($resNix);
                }
                mysqli_stmt_close($stmt);
                $stmt = null;
            }
        }

        // 4.3 Si se encontró el alumno, actualizar/registrar seguimiento y consultar NSS
        if ($row11 !== null) {
            $matri3   = (string)($row11['matricula'] ?? $matricula);
            $divi3    = (int)($row11['divi'] ?? 0);
            $planum   = (int)($row11['plan'] ?? 0);
            $tipo_alu = (int)($row11['tipo_alu'] ?? 1);

            $limpiarStr = static function (string $val): string {
                $sinEnt = str_replace(["&emsp;", "&nbsp;", "&ensp;", "\t"], '', $val);
                return trim((string)(preg_replace('/\s+/', ' ', $sinEnt) ?? ''));
            };

            $nombresRaw = $limpiarStr((string)($row11['nombre'] ?? ''));
            $appatRaw   = $limpiarStr((string)($row11['ap_pat'] ?? ''));
            $apmatRaw   = $limpiarStr((string)($row11['ap_mat'] ?? ''));

            if ($revniv2 === '9') {
                $tipo_cred = $tipo_alu;
            } elseif ($revniv !== '8') {
                $tipo_cred = in_array($divi3, [1, 2, 4], true) ? 1 : (($tipo_alu !== 1) ? $tipo_alu : 80);
            } else {
                $tipo_cred = in_array($divi3, [1, 2, 4], true) ? 10 : (($tipo_alu !== 1) ? $tipo_alu : 90);
            }

            if ($numrows11 !== 0) {
                $pasoBD    = 'Actualización de seguimiento en padrón (alumno_nix)';
                $sqlUpdNix = "UPDATE alumno_nix
                              SET band_envio = 2, band_rev = 1, reg_cita = ?, fech_cita = ?, reg_envio = ?, reg_rev = ?, usu_rev = ?
                              WHERE matricula = ?";
                $stmt = $prepararStmt($conectID, $sqlUpdNix);
                mysqli_stmt_bind_param($stmt, "ssssis", $fecha, $fecha, $fecha, $fecha, $eco, $matri3);
                if (!mysqli_stmt_execute($stmt)) {
                    throw new RuntimeException(mysqli_stmt_error($stmt));
                }
                mysqli_stmt_close($stmt);
                $stmt = null;
            }

            if ($cuenta2 === 0 && $band_imp2 !== 1) {
                $pasoBD     = 'Registro inicial de solicitud de credencial (cred_imp_reg)';
                $sqlInsCred = "INSERT INTO cred_imp_reg
                               (matricula, usuario, nombre, ap_pat, ap_mat, tipo, divi, nivel, plan, band_imp, fecha_rep, fecha_act)
                               VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1, ?, ?)";
                $stmt = $prepararStmt($conectID, $sqlInsCred);
                mysqli_stmt_bind_param(
                    $stmt,
                    "sisssiiiiss",
                    $matri3,
                    $eco,
                    $nombresRaw,
                    $appatRaw,
                    $apmatRaw,
                    $tipo_cred,
                    $divi3,
                    $tipo_alu,
                    $planum,
                    $fecha,
                    $fecha
                );
                if (!mysqli_stmt_execute($stmt)) {
                    throw new RuntimeException(mysqli_stmt_error($stmt));
                }
                mysqli_stmt_close($stmt);
                $stmt = null;
            }

            $pasoBD = 'Consulta de Número de Seguridad Social (nss)';
            $sqlNss = "SELECT nss FROM nss WHERE num = ? LIMIT 1";
            $stmt   = $prepararStmt($conectID, $sqlNss);
            mysqli_stmt_bind_param($stmt, "s", $matricula);
            if (!mysqli_stmt_execute($stmt)) {
                throw new RuntimeException(mysqli_stmt_error($stmt));
            }
            $resNss = mysqli_stmt_get_result($stmt);
            if ($resNss instanceof mysqli_result) {
                if ($rowNss = mysqli_fetch_assoc($resNss)) {
                    $nss2 = trim((string)($rowNss['nss'] ?? ''));
                }
                mysqli_free_result($resNss);
            }
            mysqli_stmt_close($stmt);
            $stmt = null;
        }
    }
} catch (Throwable $e) {
    error_log('Error en impni_rev.php [' . $pasoBD . '] Matrícula ' . $matricula . ': ' . $e->getMessage());
    $errorBDMsg = $e->getMessage();
} finally {
    if ($stmt instanceof mysqli_stmt) {
        mysqli_stmt_close($stmt);
    }
    if ($conectID instanceof mysqli) {
        mysqli_close($conectID);
    }
    if ($conectID2 instanceof mysqli) {
        mysqli_close($conectID2);
    }
}

if ($errorBDMsg !== '') {
    $renderizarAviso(
        'Ocurri&oacute; un error t&eacute;cnico en la base de datos durante: <strong>' . $esc($pasoBD) . '</strong>.',
        'Error de Base de Datos',
        false,
        $matricula,
        $errorBDMsg
    );
}

if ($cuenta2 > 1) {
    $renderizarAviso(
        'El alumno con matr&iacute;cula <strong>' . $esc($matricula) . '</strong> ya cuenta con credencial impresa previamente (' . $cuenta2 . ' registros), por lo que debe tramitar su <strong>reposici&oacute;n de credencial</strong>.'
    );
}

if ($numrows11 === 0 && $numrows111 === 0 && $numrows1111 === 0) {
    $msgNoEncontrado = 'No se encontraron datos del alumno con matr&iacute;cula <strong>' . $esc($matricula) . '</strong> en el SAE ni en el padr&oacute;n de nuevo ingreso, y tampoco cuenta con una credencial tramitada previamente.';
    $renderizarAviso($msgNoEncontrado, 'Alumno No Encontrado', true, $matricula, $avisoSae);
}

// 5. Preparar variables sanitizadas para la vista
$acentos2       = ["ADMINISTRACION", "ECONOMIA", "INGENIERIA", "COMPUTACION", "ELECTRICA", "ELECTRONICA", "FISICA", "MECANICA", "METALURGICA", "QUIMICA", "SOCIOLOGIA", "DISENO", "MAESTRIA", "INFORMACION", "VISUALIZACION", "HISTORIOGRAFIA", "OPTIMIZACION", "INTERVENCION", "EDUCACION", "ETNOGRAFIA", "GESTION", "PLANEACION", "REHABILITACION", "RECUPERACION", "CONSERVACION", "CONTEMPORANEA", "POLITICAS", "POLITICA", "PUBLICO", "ELECTROMAGNETICA", "PLANIFICACION", "BIOCLIMATICO", "GRAFICA", "ASOCIACION"];
$cambioacentos2 = ["ADMINISTRACIÓN", "ECONOMÍA", "INGENIERÍA", "COMPUTACIÓN", "ELÉCTRICA", "ELECTRÓNICA", "FÍSICA", "MECÁNICA", "METALÚRGICA", "QUÍMICA", "SOCIOLOGÍA", "DISEÑO", "MAESTRÍA", "INFORMACIÓN", "VISUALIZACIÓN", "HISTORIOGRAFÍA", "OPTIMIZACIÓN", "INTERVENCIÓN", "EDUCACIÓN", "ETNOGRAFÍA", "GESTIÓN", "PLANEACIÓN", "REHABILITACIÓN", "RECUPERACIÓN", "CONSERVACIÓN", "CONTEMPORÁNEA", "POLÍTICAS", "POLÍTICA", "PÚBLICO", "ELECTROMAGNÉTICA", "PLANIFICACIÓN", "BIOCLIMÁTICO", "GRÁFICA", "ASOCIACIÓN"];

$limpiarStr = static function (string $val): string {
    $sinEnt = str_replace(["&emsp;", "&nbsp;", "&ensp;", "\t"], '', $val);
    return trim((string)(preg_replace('/\s+/', ' ', $sinEnt) ?? ''));
};

$trimestre = trim((string)($row11['trim_ing'] ?? ''));
$l = substr($trimestre, 3, 1);
$l = match ($l) {
    '1'      => 'I',
    '2'      => 'P',
    '3', '4' => 'O',
    default  => $l,
};
$trim = substr($trimestre, 1, 2) . $l;

//$trim = str_replace($acentos2, $cambioacentos2,trimc($trimestre));
$nombres   = $esc($limpiarStr((string)($row11['nombre'] ?? '')));
$appat     = $esc($limpiarStr((string)($row11['ap_pat'] ?? '')));
$apmat     = $esc($limpiarStr((string)($row11['ap_mat'] ?? '')));
$divi3     = (int)($row11['divi'] ?? 0);
$matri3    = $esc((string)($row11['matricula'] ?? $matricula));
$estado    = (int)($row11['estado'] ?? 0);
$sexo      = $esc((string)($row11['gen'] ?? ''));
$planum    = (int)($row11['plan'] ?? 0);
$desestado = $esc((string)($row11['descripcion'] ?? ''));
$lic2      = $esc(str_replace($acentos2, $cambioacentos2, (string)($row11['lic'] ?? '')));
$nssEsc    = $esc($nss2);
$trimEsc   = $esc($trim);

if ($numrows1111 !== 0) {
    $vigenciai = $esc((string)($row11['vigencia_ini'] ?? ''));
    $vigenciaf = $esc((string)($row11['vigencia_fin'] ?? ''));
    $nacional  = $esc((string)($row11['nacionalidad'] ?? ''));
    $fechnac   = $esc((string)($row11['fecha_nacimiento'] ?? ''));
    $correop   = $esc((string)($row11['correo'] ?? ''));
} else {
    $vigenciai = '';
    $vigenciaf = '';
    $nacional  = $esc((string)($row11['nac'] ?? ''));
    $fechnac   = $esc((string)($row11['fech_nac'] ?? ''));
    $correop   = $esc((string)($row11['correop'] ?? ''));
}

if ($cuenta2 === 1 && $band_imp2 !== 1) {
    $leyen2 = "El alumno ya cuenta con un registro de impresión de credencial.";
} elseif ($cuenta2 === 1 && $band_imp2 === 1) {
    $leyen2 = "Es la primera credencial del alumno (solicitud iniciada sin impresión concluida).";
} else {
    $leyen2 = "";
}

if ($estado === 2) {
    $leyen  = "Favor de revisar el estado y pago en el SAE. ( " . $desestado . " )";
    $cleyen = 'style="color: crimson;"';
} elseif (in_array($estado, [1, 10, 11], true)) {
    $leyen  = "Tiene el estado correcto para tramitarle su credencial de nuevo ingreso. ( " . $desestado . " )";
    $cleyen = 'style="color: green;"';
} else {
    $leyen  = "No es posible tramitarle la credencial por el estado actual del alumno. ( " . $desestado . " )";
    $cleyen = 'style="color: crimson;"';
}

if ($revniv2 === '9') {
    $descri3 = ($tipo_alu >= 110) ? "Estancia de postdoctorado presencial" : "Estancia de investigacion presencial";
} elseif ($revniv !== '8') {
    if (in_array($divi3, [1, 2, 4], true)) {
        $descri3 = "Licenciatura nuevo ingreso presencial";
    } else {
        $descri3 = ($tipo_cred === 90) ? "Movilidad posgrado nuevo ingreso presencial" : "Movilidad licenciatura nuevo ingreso presencial";
    }
} else {
    $descri3 = in_array($divi3, [1, 2, 4], true) ? "Posgrado nuevo ingreso presencial" : "Movilidad posgrado nuevo ingreso presencial";
}

$estadoPermitido = in_array($estado, [1, 2, 10, 11], true);

echo pcse(1, 1, $csrfTokenRaw, $menuAgrupado, $cspNonce);
?>
<!-------------------------------------->
<div class="contenido-int">
<div class="row justify-content-center" align="center">
<div class="subtitulo-rojo" align="center">Credencial Nuevo Ingreso</div>	
<div align="center">
  <div>&nbsp;</div>
  <h4>Datos del alumno</h4>
  <div id="impni_rev_inf" aria-live="polite"></div>
  <?php if ($estadoPermitido): ?>
  <form enctype="multipart/form-data" action="impni_rev_gen.php" name="credni" method="POST" id="credni" novalidate>
    <input type="hidden" name="csrf_token" value="<?= $csrfTokenSeguro ?>">
  <?php else: ?>
  <form action="impni.php" name="actalum" method="GET" id="actalum">
  <?php endif; ?>

    <?php if ($cuenta2 === 1): ?>
	 <div class="row mb-4 text-center">
          <label for="observaciones" class="sm:col-3 col-form-label">Observaciones:</label>
          <div class="sm:col-9">
            <input style="color: crimson;" type="text" name="observaciones" id="observaciones" class="form-control" value="<?= $esc($leyen2) ?>" readonly>
        <input type="hidden" name="cuenta2" id="cuenta2" value="<?= $cuenta2 ?>" />
          </div>
        </div>  
    <?php else: ?>
    <input type="hidden" name="cuenta2" id="cuenta2" value="<?= $cuenta2 ?>" />
    <?php endif; ?>
	<div class="row mb-4 text-center">
          <label for="estado" class="sm:col-3 col-form-label">Estado:</label>
          <div class="sm:col-9">
           <input type="text" <?= $cleyen ?> name="estado" id="estado" class="form-control" value="<?= $leyen ?>" readonly>
        <input type="hidden" name="estado2" id="estado2" value="<?= $estado ?>" />
          </div>
        </div> 
    <!----------------->
	   <div class="row mb-4 text-center">
          <label for="matricula" class="sm:col-3 col-form-label">Matr&iacute;cula:</label>
          <div class="sm:col-9">
           <input type="text" name="matricula" id="matricula" class="form-control" value="<?= $matri3 ?>" readonly>
          </div>
        </div>
	<div class="row mb-4 text-center">
          <label for="nombre" class="sm:col-3 col-form-label">Nombre:</label>
          <div class="sm:col-9">
          <input type="text" name="nombre" id="nombre" class="form-control" value="<?= $nombres ?>" maxlength="100" required>
        <input type="hidden" name="sexo" value="<?= $sexo ?>" />
        <input type="hidden" name="carrera" value="<?= $planum ?>" />
          </div>
        </div>   
    <div class="row mb-4 text-center">
          <label for="appat" class="sm:col-3 col-form-label">Apellido Paterno:</label>
          <div class="sm:col-9">
           <input type="text" name="appat" id="appat" class="form-control" value="<?= $appat ?>" maxlength="100" required>
          </div>
        </div>
	<div class="row mb-4 text-center">
          <label for="apmat" class="sm:col-3 col-form-label">Apellido Materno:</label>
          <div class="sm:col-9">
          <input type="text" name="apmat" id="apmat" class="form-control" value="<?= $apmat ?>" maxlength="100">
          </div>
        </div>
    <div class="row mb-4 text-center">
          <label for="lic" class="sm:col-3 col-form-label">Plan de estudios:</label>
          <div class="sm:col-9">
           <input type="text" name="lic" id="lic" class="form-control" value="<?= $lic2 ?>" readonly>
          </div>
        </div>
	  <div class="row mb-4 text-center">
          <label for="divi" class="sm:col-3 col-form-label">Divisi&oacute;n:</label>
          <div class="sm:col-9">
           <input type="text" name="divi" id="divi" class="form-control" value="<?php echo match ($divi3) { 1 => 'CBI', 2 => 'CSH', 4 => 'CAD', 8 => 'Movilidad', default => 'No encontrado' }; ?>" readonly>
        <input type="hidden" name="division" value="<?= $divi3 ?>" />
          </div>
        </div>
	   <div class="row mb-4 text-center">
          <label for="trim" class="sm:col-3 col-form-label">Trimestre de Ingreso:</label>
          <div class="sm:col-9">
           <input type="text" name="trim" id="trim" class="form-control" value="<?= $trimEsc ?>" readonly>
          </div>
        </div>
	   <div class="row mb-4 text-center">
          <label for="nss" class="sm:col-3 col-form-label">NSS:</label>
          <div class="sm:col-9">
          <input type="text" class="form-control" name="nss" id="nss" value="<?= $nssEsc ?>" maxlength="15" inputmode="numeric">
          </div>
        </div>
    
   
   

    <?php if ($numrows1111 !== 0 || $numrows11 !== 0 || $numrows111 !== 0): ?>
	<div class="row mb-4 text-center">
          <label for="nacional" class="sm:col-3 col-form-label">Nacionalidad:</label>
          <div class="sm:col-9">
           <input type="text" class="form-control" name="nacional" id="nacional" value="<?= $nacional ?>">
          </div>
        </div>
	  <div class="row mb-4 text-center">
          <label for="fechnac" class="sm:col-3 col-form-label">Fecha de Nacimiento:</label>
          <div class="sm:col-9">
            <input type="date" id="fechnac" class="form-control" name="fechnac" value="<?= $fechnac ?>" readonly>
          </div>
        </div>
	  <div class="row mb-4 text-center">
          <label for="email" class="sm:col-3 col-form-label">Correo Electr&oacute;nico:</label>
          <div class="sm:col-9">
             <input type="email" class="form-control" name="correo" id="correo" value="<?= $correop ?>" readonly>
          </div>
        </div>
    
    <?php endif; ?>

    <?php if ($numrows1111 !== 0): ?>
    
	 <div class="row mb-4 text-center">
          <label for="vigencia53" class="sm:col-3 col-form-label">Fecha de inicio de vigencia:</label>
          <div class="sm:col-9">
            <input type="date" id="vigencia53" class="form-control" name="vigencia53" value="<?= $vigenciai ?>" readonly>
          </div>
        </div> 
	  <div class="row mb-4 text-center">
          <label for="vigencia63" class="sm:col-3 col-form-label">Fecha de fin de vigencia:</label>
          <div class="sm:col-9">
            <input type="date" id="vigencia63" class="form-control" name="vigencia63" value="<?= $vigenciaf ?>" readonly>
          </div>
        </div> 
    
   
    <?php endif; ?>
     <div class="row mb-4 text-center">
          <label for="tipores2" class="sm:col-3 col-form-label">Tipo de credencial</label>
          <div class="sm:col-9">
            <input type="text" name="tipores2" id="tipores2" class="form-control" value="<?= $esc($descri3) ?>" readonly>
        <input type="hidden" name="tipocred" id="tipocred" value="<?= $tipo_cred ?>" />
          </div>
        </div> 
    

    <?php if ($estadoPermitido): ?>
	<div class="row mb-4 text-center">
          <label for="foto" class="sm:col-3 col-form-label">Fotograf&iacute;a:</label>
          <div class="sm:col-9">
            <input type="hidden" name="MAX_FILE_SIZE" value="3000001" />
        <input type="file" class="form-control" name="foto" id="foto" accept="image/jpeg, image/jpg" required>
          </div>
        </div>
	  <div class="row mb-4 text-center">
          <label for="firma" class="sm:col-3 col-form-label">Firma:</label>
          <div class="sm:col-9">
           <input type="file" class="form-control" name="firma" id="firma" accept="image/jpeg, image/jpg" required>
          </div>
        </div> 
    
    <div>&nbsp;</div>
	  <div align="center">
    <div class="row" align="center">
      <div class="sm:col-6 p-3 mx-auto">
        <button type="submit" form="credni" id="btnEnviarCred" class="w-50 btn-solid theme-success"><i class="bi bi-arrow-right-square"></i>&nbsp;Enviar</button>
      </div>
      
      <div class="sm:col-6 p-3 mx-auto">
        <a href="impni.php" class="w-50 btn-solid theme-primary" role="button"><i class="bi bi-arrow-left-square"></i>&nbsp;Regresar</a>
      </div>
    </div>
  </div>
    
    <?php else: ?>
    <div>&nbsp;</div>
	   <div align="center">
    <div class="row" align="center">
      <div class="sm:col-12 p-3 mx-auto">
        <a href="impni.php" class="w-50 btn-solid theme-primary" role="button"><i class="bi bi-arrow-left-square"></i>&nbsp;Regresar</a>
      </div>
    </div>
  </div>
   
    <?php endif; ?>
  </form>
  <div>&nbsp;</div>
</div></div></div>
<?php
echo fcse(1, 1);
?>
<!------------------------------------>
<script nonce="<?= $nonceSeguro ?>">
document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("credni");
  const contenedorRespuesta = document.getElementById("impni_rev_inf");
  const btnEnviar = document.getElementById("btnEnviarCred");
  const textoBtnOriginal = btnEnviar ? btnEnviar.innerHTML : "";

  function mostrarAlerta(mensaje, elemento = null) {
    if (contenedorRespuesta) {
      contenedorRespuesta.innerHTML = "";
      const div = document.createElement("div");
      div.className = "alert alert-danger text-center";
      div.setAttribute("role", "alert");
      const strong = document.createElement("strong");
      strong.textContent = mensaje;
      div.appendChild(strong);
      contenedorRespuesta.appendChild(div);
    }
    if (elemento) {
      elemento.classList.add("is-invalid");
      elemento.setAttribute("aria-invalid", "true");
      elemento.style.borderColor = "#dc3545";
      elemento.style.boxShadow = "0 0 0 0.25rem rgba(220, 53, 69, 0.25)";
      elemento.scrollIntoView({ behavior: "smooth", block: "center" });
      elemento.focus({ preventScroll: true });
    }
  }

  function limpiarErrores() {
    if (contenedorRespuesta) contenedorRespuesta.innerHTML = "";
    document.querySelectorAll(".is-invalid").forEach((el) => {
      el.classList.remove("is-invalid");
      el.removeAttribute("aria-invalid");
      el.style.borderColor = "";
      el.style.boxShadow = "";
    });
  }

  window.addEventListener("pageshow", function () {
    if (btnEnviar) {
      btnEnviar.disabled = false;
      btnEnviar.innerHTML = textoBtnOriginal;
    }
  });

  if (form) {
    form.addEventListener("submit", function (e) {
      limpiarErrores();

      const nombre = document.getElementById("nombre");
      const paterno = document.getElementById("appat");
      const materno = document.getElementById("apmat");
      const nss = document.getElementById("nss");
      const foto = document.getElementById("foto");
      const firma = document.getElementById("firma");
      const cuenta = document.getElementById("cuenta2");

      const regexInvalido = /["'*?¿¡!<>|%=(){}\[\]]|(?:<\s*script|<\s*iframe|\b(?:select|insert|update|delete|drop|alter|create|truncate|exec|union)\b)/i;

      if (!nombre || nombre.value.trim() === "") {
        e.preventDefault();
        mostrarAlerta("Por favor, escriba el Nombre del alumno.", nombre);
        return;
      }
      if (regexInvalido.test(nombre.value)) {
        e.preventDefault();
        mostrarAlerta("Por favor, ingrese solo caracteres válidos en el Nombre.", nombre);
        return;
      }

      if (!paterno || paterno.value.trim() === "") {
        e.preventDefault();
        mostrarAlerta("Por favor, escriba el Apellido Paterno.", paterno);
        return;
      }
      if (regexInvalido.test(paterno.value)) {
        e.preventDefault();
        mostrarAlerta("Por favor, ingrese solo caracteres válidos en el Apellido Paterno.", paterno);
        return;
      }

      if (materno && materno.value.trim() !== "" && regexInvalido.test(materno.value)) {
        e.preventDefault();
        mostrarAlerta("Por favor, ingrese solo caracteres válidos en el Apellido Materno.", materno);
        return;
      }

      if (nss && nss.value.trim() !== "" && !/^\d{1,15}$/.test(nss.value.trim())) {
        e.preventDefault();
        mostrarAlerta("El NSS debe contener únicamente números (máximo 15 dígitos).", nss);
        return;
      }

      // Validar Fotografía
      if (!foto || !foto.files || foto.files.length === 0) {
        e.preventDefault();
        mostrarAlerta("Por favor, seleccione una fotografía.", foto);
        return;
      }
      const archivoFoto = foto.files[0];
      const extFoto = archivoFoto.name.split(".").pop().toLowerCase();
      if (archivoFoto.size > 3000001) {
        e.preventDefault();
        mostrarAlerta("Foto de tamaño muy grande, favor de disminuir el tamaño (máximo 3 MB).", foto);
        return;
      }
      if (archivoFoto.size < 100) {
        e.preventDefault();
        mostrarAlerta("Foto de tamaño muy pequeño, favor de revisar su archivo.", foto);
        return;
      }
      if (extFoto !== "jpg" && extFoto !== "jpeg") {
        e.preventDefault();
        mostrarAlerta("Formato no válido de la foto (solo JPG o JPEG).", foto);
        return;
      }

      // Validar Firma
      if (!firma || !firma.files || firma.files.length === 0) {
        e.preventDefault();
        mostrarAlerta("Por favor, seleccione una firma.", firma);
        return;
      }
      const archivoFirma = firma.files[0];
      const extFirma = archivoFirma.name.split(".").pop().toLowerCase();
      if (archivoFirma.size > 3000001) {
        e.preventDefault();
        mostrarAlerta("Firma de tamaño muy grande, favor de disminuir el tamaño (máximo 3 MB).", firma);
        return;
      }
      if (archivoFirma.size < 100) {
        e.preventDefault();
        mostrarAlerta("Firma de tamaño muy pequeño, favor de revisar su archivo.", firma);
        return;
      }
      if (extFirma !== "jpg" && extFirma !== "jpeg") {
        e.preventDefault();
        mostrarAlerta("Formato no válido de la firma (solo JPG o JPEG).", firma);
        return;
      }

      const cuentav = cuenta ? cuenta.value : "0";
      const mensajeConfirm = (cuentav === "1")
        ? "¿Está seguro que desea volver a reimprimir la credencial?"
        : "¿Los datos del alumno están correctos?";

      if (!window.confirm(mensajeConfirm)) {
        e.preventDefault();
        return;
      }

      if (btnEnviar) {
        btnEnviar.disabled = true;
        btnEnviar.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>&nbsp;Generando...';
      }
    });
  }
});
</script>
</body></html>