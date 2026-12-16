<?php
declare(strict_types=1);

// 1. Cargar librería ANTES de iniciar sesión para usar el mismo nombre de cookie (__Host-CSESESSID / CSESESSID)
require_once __DIR__ . "/../conex/lib.php";

iniciar_sesion_segura();
$cspNonce = obtener_csp_nonce();
enviar_cabeceras_seguridad($cspNonce);

// 2. Verificar sesión autenticada, consistencia de huella y permisos de menú
$sesionInfo   = verificar_sesion_cse(1, ['impni.php', 'impni_rev.php', 'impni_rev_gen.php'], true);
$menuAgrupado = $sesionInfo['menu'];

$esc             = static fn(string $texto): string => htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$csrfTokenRaw    = (string)($_SESSION['csrf_token'] ?? '');
$csrfTokenSeguro = $esc($csrfTokenRaw);
$nonceSeguro     = $esc($cspNonce);

$renderizarAviso = static function (string $mensajeHtml, string $tituloHtml = 'Aviso') use ($csrfTokenRaw, $menuAgrupado, $cspNonce): never {
    echo pcse(1, 1, $csrfTokenRaw, $menuAgrupado, $cspNonce);
    ?>
<div class="barra-roja titulo" align="center"><?= $tituloHtml ?></div>
<div class="row g-3" align="left">
  <div>&nbsp;</div>
  <div>&nbsp;</div>
  <div class="contenido-blanco h5" align="center"><?= $mensajeHtml ?></div>
  <div>&nbsp;</div>
  <div align="center">
    <a class="btn btn-primary btn-lg" style="width: 300px;" role="button" href="impni.php">Regresar</a>
  </div>
  <div>&nbsp;</div>
  <div>&nbsp;</div>
</div>
<?php
    echo fcse(1, 0);
    exit();
};

// 3. Validar método POST, origen y token CSRF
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

// 4. Validar y sanear entradas POST
$matricula = trim((string)($_POST['matricula'] ?? ''));
if (!preg_match('/^\d{6,12}$/', $matricula)) {
    $renderizarAviso('La matr&iacute;cula proporcionada no es v&aacute;lida.');
}

$revniv2   = substr($matricula, 0, 1);
$div1      = filter_input(INPUT_POST, 'division', FILTER_VALIDATE_INT) ?? 0;
$tipo_cred = filter_input(INPUT_POST, 'tipocred', FILTER_VALIDATE_INT) ?? 0;
$sexo      = filter_input(INPUT_POST, 'sexo', FILTER_VALIDATE_INT) ?? 0;

$limpiarTexto = static function (string $valor, int $maxLen = 120): string {
    $limpio = preg_replace('/[\x00-\x1F\x7F]/u', '', trim($valor)) ?? '';
    return mb_substr($limpio, 0, $maxLen, 'UTF-8');
};

$pat       = mb_strtoupper($limpiarTexto((string)($_POST['appat'] ?? ''), 100), 'UTF-8');
$mat       = mb_strtoupper($limpiarTexto((string)($_POST['apmat'] ?? ''), 100), 'UTF-8');
$nombres   = mb_strtoupper($limpiarTexto((string)($_POST['nombre'] ?? ''), 100), 'UTF-8');
$apellidos = trim($pat . ' ' . $mat);
$lic       = $limpiarTexto((string)($_POST['lic'] ?? ''), 180);

if ($nombres === '' || $pat === '') {
    $renderizarAviso('El nombre y apellido paterno del alumno son obligatorios.');
}

$nssRaw = trim((string)($_POST['nss'] ?? ''));
$nss    = preg_match('/^\d{1,15}$/', $nssRaw) ? $nssRaw : '';

// Fechas de vigencia para matrículas que inician con 9
$ano1  = '';
$ano2  = '';
$cmes1 = '';
$cmes2 = '';

$obtenerMesAbrev = static function (int $numMes): string {
    return match ($numMes) {
        1  => 'ENE.',
        2  => 'FEB.',
        3  => 'MAR.',
        4  => 'ABR.',
        5  => 'MAY.',
        6  => 'JUN.',
        7  => 'JUL.',
        8  => 'AGO.',
        9  => 'SEP.',
        10 => 'OCT.',
        11 => 'NOV.',
        12 => 'DIC.',
        default => '',
    };
};

if ($revniv2 === '9') {
    $fechvig1 = trim((string)($_POST['vigencia53'] ?? ''));
    $fechvig2 = trim((string)($_POST['vigencia63'] ?? ''));
    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $fechvig1) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $fechvig2)) {
        $ano1  = substr($fechvig1, 0, 4);
        $ano2  = substr($fechvig2, 0, 4);
        $cmes1 = $obtenerMesAbrev((int)substr($fechvig1, 5, 2));
        $cmes2 = $obtenerMesAbrev((int)substr($fechvig2, 5, 2));
    }
}

$division = match ($div1) {
    1 => 'C.B.I.',
    2 => 'C.S.H.',
    4 => 'C.A.D.',
    8 => 'MOVILIDAD',
    default => '',
};

if ($tipo_cred >= 1 && $tipo_cred <= 9) {
    $titulo = 'LICENCIATURA';
} elseif ($tipo_cred >= 80 && $tipo_cred <= 89) {
    $titulo = 'LICENCIATURA';
} elseif ($tipo_cred >= 10 && $tipo_cred <= 19) {
    $titulo = 'POSGRADO';
} elseif ($tipo_cred >= 90 && $tipo_cred <= 99) {
    $titulo = 'POSGRADO';
} elseif ($tipo_cred >= 100 && $tipo_cred <= 119) {
    $titulo = match ($sexo) {
        1 => 'INVITADA',
        2 => 'INVITADO',
        3 => 'PERSONA INVITADA',
        default => 'INVITADO',
    };
} else {
    $titulo = 'LICENCIATURA';
}

$ctit = match ($sexo) {
    1 => 'ALUMNA',
    2 => 'ALUMNO',
    default => 'ALUMNO',
};

$ano   = (int)date('Y');
$fech1 = (string)($ano + 1);
$fech2 = (string)($ano + 2);
$fech3 = (string)($ano + 3);
$fech4 = (string)($ano + 4);
$fech5 = (string)($ano + 5);
$cmes  = $obtenerMesAbrev((int)date('n'));

// 5. Validar y guardar Fotografía y Firma de forma segura
$procesarImagenSubida = static function (?array $archivo, string $dirRelativo, string $matricula): ?string {
    if (!is_array($archivo) || ($archivo['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return null;
    }

    $tam = (int)($archivo['size'] ?? 0);
    if ($tam < 100 || $tam > 3000001) {
        return null;
    }

    $tmpName = (string)($archivo['tmp_name'] ?? '');
    if ($tmpName === '' || !is_uploaded_file($tmpName)) {
        return null;
    }

    $extOrig = strtolower(pathinfo((string)($archivo['name'] ?? ''), PATHINFO_EXTENSION));
    if (!in_array($extOrig, ['jpg', 'jpeg'], true)) {
        return null;
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = $finfo->file($tmpName);
    if (!in_array($mime, ['image/jpeg', 'image/pjpeg'], true)) {
        return null;
    }

    $dirAbs = __DIR__ . '/' . trim($dirRelativo, '/');
    if (!is_dir($dirAbs) && !@mkdir($dirAbs, 0755, true)) {
        return null;
    }

    $baseReal = realpath($dirAbs);
    if ($baseReal === false) {
        return null;
    }

    foreach (['jpg', 'jpeg'] as $extPrev) {
        $prevPath = $baseReal . DIRECTORY_SEPARATOR . $matricula . '.' . $extPrev;
        if (is_file($prevPath)) {
            @unlink($prevPath);
        }
    }

    $destino = $baseReal . DIRECTORY_SEPARATOR . $matricula . '.' . $extOrig;
    if (!move_uploaded_file($tmpName, $destino)) {
        return null;
    }

    return $extOrig;
};

$extFoto = $procesarImagenSubida($_FILES['foto'] ?? null, 'Fotos', $matricula);
if ($extFoto === null) {
    $renderizarAviso('Hubo un error al subir la foto. Verifique que sea una imagen JPG/JPEG v&aacute;lida menor a 3 MB.');
}

$extFirma = $procesarImagenSubida($_FILES['firma'] ?? null, 'Firmas', $matricula);
if ($extFirma === null) {
    @unlink(__DIR__ . '/Fotos/' . $matricula . '.' . $extFoto);
    $renderizarAviso('Hubo un error al subir la firma. Verifique que sea una imagen JPG/JPEG v&aacute;lida menor a 3 MB.');
}

$direccionfo3 = './Fotos/' . $matricula . '.' . $extFoto;
$direccionfi3 = './Firmas/' . $matricula . '.' . $extFirma;

// 6. Operaciones atómicas en BD con consultas preparadas
require_once __DIR__ . "/../conex/cnnServEsc.php";

$conectID          = null;
$stmt              = null;
$errorBD           = false;
$sinCoincidencias  = false;
$transaccionActiva = false;
$fecha             = date('Y-m-d H:i:s');
$id_cred_imp_reg   = 0;
$numimp            = 1;

try {
    $conectID = crearConexionEsc();
    if (!($conectID instanceof mysqli)) {
        throw new RuntimeException('No se pudo conectar a Servicios Escolares.');
    }

    mysqli_set_charset($conectID, 'utf8mb4');
    mysqli_begin_transaction($conectID);
    $transaccionActiva = true;

    // 6.1 Actualizar o insertar NSS si fue capturado
    if ($nss !== '' && $nss !== '0') {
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

    // 6.2 Actualizar registro en alumno_nix
    $sqlUpdNix = "UPDATE alumno_nix
                  SET ap_pat = ?, ap_mat = ?, nombre = ?, band_envio = 3, extp = ?, exti = ?
                  WHERE matricula = ?";
    $stmt = mysqli_prepare($conectID, $sqlUpdNix);
    mysqli_stmt_bind_param($stmt, "ssssss", $pat, $mat, $nombres, $extFoto, $extFirma, $matricula);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    $stmt = null;

    // 6.3 Consultar último registro de cred_imp_reg con bloqueo FOR UPDATE
    $sqlCred = "SELECT id_cred_imp_reg, num_imp
                FROM cred_imp_reg
                WHERE matricula = ? AND tipo IN (1, 10, 80, 90, 100, 110)
                ORDER BY id_cred_imp_reg DESC
                LIMIT 1 FOR UPDATE";
    $stmt = mysqli_prepare($conectID, $sqlCred);
    mysqli_stmt_bind_param($stmt, "s", $matricula);
    mysqli_stmt_execute($stmt);
    $resCred = mysqli_stmt_get_result($stmt);
    $rowCred = mysqli_fetch_assoc($resCred);
    mysqli_free_result($resCred);
    mysqli_stmt_close($stmt);
    $stmt = null;

    if (!$rowCred) {
        $sinCoincidencias = true;
        mysqli_rollback($conectID);
        $transaccionActiva = false;
    } else {
        $id_cred_imp_reg = (int)($rowCred['id_cred_imp_reg'] ?? 0);
        $numimp          = ((int)($rowCred['num_imp'] ?? 0)) + 1;

        $sqlUpdCred = "UPDATE cred_imp_reg
                       SET usuario2 = ?, band_imp = 0, impresion = 1, num_imp = ?, fecha_imp = ?, fecha_act = ?, tipo = ?
                       WHERE id_cred_imp_reg = ?";
        $stmt = mysqli_prepare($conectID, $sqlUpdCred);
        mysqli_stmt_bind_param($stmt, "iissii", $eco, $numimp, $fecha, $fecha, $tipo_cred, $id_cred_imp_reg);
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
    error_log('Error en impni_rev_gen.php: ' . $e->getMessage());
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
    redirigir_error_cse(1, 100, 1, '../admin/impni.php');
}

if ($sinCoincidencias) {
    redirigir_error_cse(1, 101, 1, '../admin/impni.php');
}

// 7. Determinar hoja de estilos de credencial
if (
    ($tipo_cred >= 1 && $tipo_cred <= 9) ||
    ($tipo_cred >= 20 && $tipo_cred <= 29) ||
    ($tipo_cred >= 80 && $tipo_cred <= 89) ||
    ($tipo_cred >= 120 && $tipo_cred <= 129)
) {
    $cssCredencial = './css/credl.css';
} elseif (
    ($tipo_cred >= 100 && $tipo_cred <= 119) ||
    ($tipo_cred >= 140 && $tipo_cred <= 159)
) {
    $cssCredencial = './css/credd.css';
} else {
    $cssCredencial = './css/credp.css';
}

$matriculaEsc = $esc($matricula);
?>
<!DOCTYPE html>
<html lang="es-MX">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="<?= $csrfTokenSeguro ?>">
<link href="<?= $esc($cssCredencial) ?>" rel="stylesheet" type="text/css" />
<title>Credencial</title>
</head>
<body>
<div id="credencial-frente">
  <h5 id="titnombre"><?= $esc($ctit) ?></h5>
  <h5 id="grado" align="center"><?= $esc($titulo) ?></h5>
  <h5 id="nombres"><?= $esc($nombres) ?></h5>
  <h5 id="apellidos"><?= $esc($apellidos) ?></h5>
  <h5 id="titplan">PLAN DE ESTUDIOS</h5>
  <h5 id="plan"><?= $esc($lic) ?></h5>
  <h5 id="titdivision">DIVISI&Oacute;N</h5>
  <h5 id="division"><?= $esc($division) ?></h5>
  <h5 id="titmatricula">MATR&Iacute;CULA</h5>
  <h5 id="matricula"><?= $matriculaEsc ?></h5>
  <h3 id="mex">MX</h3>
  <img src="<?= $esc($direccionfo3) ?>" name="foto" class="foto" id="fotografia" alt="Fotografía">
</div>
<div id="credencial-reverso">
  <div id="contenedor-direccion">
    <h5 id="direccion">UNIVERSIDAD AUT&Oacute;NOMA METROPOLITANA<br/>
      UNIDAD AZCAPOTZALCO</h5>
    <h3 id="subdireccion">Av. San Pablo #420, Col. Nueva el Rosario,<br/>
      Alcald&iacute;a Azcapotzalco, CDMX C.P. 02128<br />
      Tel: (52) 55-5318-9000</h3>
  </div>
  <div id="codigo">*<?= $matriculaEsc ?>*</div>
  <?php if ($nss !== '' && $nss !== '0'): ?>
  <div id="nss">
    <h3>NSS: <?= $esc($nss) ?></h3>
  </div>
  <?php endif; ?>
  <div id="soyuam" align="center">
    <h3>https://www.azc.uam.mx/credencial</h3>
  </div>
  <?php if (($tipo_cred >= 100 && $tipo_cred <= 119) || ($tipo_cred >= 140 && $tipo_cred <= 159)): ?>
  <div id="vencimiento"><h4>&emsp;&emsp;&emsp;&emsp;INICIO DE VIGENCIA: <?= $esc($cmes1 . ' ' . $ano1) ?>&emsp;&emsp;&emsp;&emsp;FIN DE VIGENCIA: <?= $esc($cmes2 . ' ' . $ano2) ?></h4></div>
  <?php else: ?>
  <div id="vencimiento"><h4>VENCIMIENTO: <?= $esc($cmes . ' ' . $fech1) ?>&emsp;&emsp;VIGENCIA:</h4></div>
  <div id="vigencia1"><h3><?= $esc($cmes) ?><br /><?= $esc($fech2) ?></h3></div>
  <div id="vigencia2"><h3><?= $esc($cmes) ?><br /><?= $esc($fech3) ?></h3></div>
  <div id="vigencia3"><h3><?= $esc($cmes) ?><br /><?= $esc($fech4) ?></h3></div>
  <div id="vigencia4"><h3><?= $esc($cmes) ?><br /><?= $esc($fech5) ?></h3></div>
  <?php endif; ?>
  <div id="contenedor-firma-alumno"><img src="<?= $esc($direccionfi3) ?>" name="firma" class="firma" id="firma" alt="Firma"></div>
  <div id="linea2"></div>
  <h6 id="titnombre2"><?= $esc($ctit) ?></h6>
</div>

<div align="center" id="botonera"><br/>
  <br/>
  <form action="borra.php" name="formCancelar" method="POST" id="formCancelar">
    <input type="hidden" name="csrf_token" value="<?= $csrfTokenSeguro ?>">
    <input type="hidden" name="num" value="<?= $matriculaEsc ?>" id="num">
    <input type="hidden" name="num_imp" value="<?= $numimp ?>" id="num_imp">
    <input type="hidden" name="niv" value="1" id="niv">
    <input type="hidden" name="idcredimp" value="<?= $id_cred_imp_reg ?>" id="idcredimp">
    <input type="hidden" name="extfi" value="<?= $esc($extFirma) ?>" id="extfi">
    <input type="hidden" name="extfo" value="<?= $esc($extFoto) ?>" id="extfo">
    <button type="submit" id="btnCancelarSol" style="background-color: #DF0729; color: #FFF; font-size: 400%; width: 600px;">
      &emsp;&emsp;&emsp;Cancelar Solicitud&emsp;&emsp;&emsp;
    </button>
  </form>
  <br/><br/><br/><br/>
  <a id="btnImprimirCred" style="background-color: #198754; color: #FFF; font-size: 400%; text-decoration: none; font-family: Verdana, Arial, sans-serif;" href="#">&ensp;&ensp;&ensp;&ensp;Imprimir Credencial&ensp;&ensp;&ensp;&ensp;</a>
  <br/><br/><br/><br/>
  <br/><br/><br/><br/>
  <form action="impni.php" name="formRegresar" method="GET" id="formRegresar">
    <input type="hidden" id="csrf_token_reg" value="<?= $csrfTokenSeguro ?>">
    <input type="hidden" name="extfi" value="<?= $esc($extFirma) ?>" id="extfi_reg">
    <input type="hidden" name="extfo" value="<?= $esc($extFoto) ?>" id="extfo_reg">
    <input type="hidden" name="num" value="<?= $matriculaEsc ?>" id="num_reg">
    <button type="submit" id="btnRegresarCred" style="background-color: #0d6efd; color: #FFF; font-size: 400%;">&emsp;&emsp;&emsp;&emsp;&emsp;Regresar&emsp;&emsp;&emsp;&emsp;&emsp;</button>
  </form>
  <br/><br/>
</div>

<script nonce="<?= $nonceSeguro ?>">
document.addEventListener("DOMContentLoaded", function () {
  const btnImprimir = document.getElementById("btnImprimirCred");
  if (btnImprimir) {
    btnImprimir.addEventListener("click", function (e) {
      e.preventDefault();
      window.print();
    });
  }

  const formCancelar = document.getElementById("formCancelar");
  if (formCancelar) {
    formCancelar.addEventListener("submit", function (e) {
      if (!window.confirm("¿Está seguro que desea cancelar la solicitud de impresión?")) {
        e.preventDefault();
      }
    });
  }

  const formRegresar = document.getElementById("formRegresar");
  const btnRegresar  = document.getElementById("btnRegresarCred");
  if (formRegresar) {
    formRegresar.addEventListener("submit", async function (e) {
      e.preventDefault();
      if (btnRegresar) btnRegresar.disabled = true;

      const matv      = document.getElementById("num_reg")?.value || "";
      const extfiv    = document.getElementById("extfi_reg")?.value || "";
      const extfov    = document.getElementById("extfo_reg")?.value || "";
      const csrfToken = document.getElementById("csrf_token_reg")?.value || "";

      try {
        const bodyData = new URLSearchParams({
          csrf_token: csrfToken,
          num: matv,
          extfo: extfov,
          extfi: extfiv
        });

        await fetch("regresa.php", {
          method: "POST",
          body: bodyData,
          credentials: "same-origin",
          headers: {
            "X-Requested-With": "XMLHttpRequest"
          }
        });
      } catch (err) {
        console.error("Error al invocar regresa.php:", err);
      } finally {
        window.location.href = "impni.php";
      }
    });
  }
});
</script>
</body>
</html>