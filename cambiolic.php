<?php
declare(strict_types=1);

require_once __DIR__ . "/conex/lib.php";
require_once __DIR__ . "/conex/cnnServEsc.php";

// Iniciar sesión segura, generar nonce CSP y enviar cabeceras de seguridad
iniciar_sesion_segura();
$cspNonceRaw = obtener_csp_nonce();
enviar_cabeceras_seguridad($cspNonceRaw);

if (!in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true)) {
    http_response_code(405);
    header('Allow: GET, HEAD');
    exit;
}

$planes   = [];
$conectID = null;
$stmt     = null;

try {
    $conectID = crearConexionEsc();
    if (!($conectID instanceof mysqli)) {
        throw new RuntimeException("No se pudo establecer conexión a la base de datos.");
    }

    mysqli_set_charset($conectID, 'utf8mb4');

    $nivelMax    = 2;
    $divExcluida = 0;
    $sql = "SELECT planid, descripcion, idunidad, divdircoorid
            FROM plan
            WHERE idunidad IS NOT NULL
              AND idnivel < ?
              AND idtipo IS NOT NULL
              AND divdircoorid != ?
            ORDER BY idunidad, divdircoorid, planid ASC";

    $stmt = mysqli_prepare($conectID, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $nivelMax, $divExcluida);
    mysqli_stmt_execute($stmt);
    $resultgrup1 = mysqli_stmt_get_result($stmt);

    while ($row = mysqli_fetch_assoc($resultgrup1)) {
        $planes[] = [
            'planid'       => (int)$row['planid'],
            'descripcion'  => trim((string)$row['descripcion']),
            'idunidad'     => (int)$row['idunidad'],
            'divdircoorid' => (int)$row['divdircoorid'],
        ];
    }

    mysqli_free_result($resultgrup1);

    if (empty($planes)) {
        header("Location: ./conex/err_reg.php?ErrCode=101&Tipo=1&Pag=" . rawurlencode("../index.php"), true, 303);
        exit;
    }
} catch (Throwable $e) {
    error_log("Error SQL en cambio_lic.php: " . $e->getMessage());
    header("Location: ./conex/err_reg.php?ErrCode=100&Tipo=1&Pag=" . rawurlencode("../index.php"), true, 303);
    exit;
} finally {
    if ($stmt instanceof mysqli_stmt) {
        mysqli_stmt_close($stmt);
    }
    if ($conectID instanceof mysqli) {
        mysqli_close($conectID);
    }
}

$unidades = [
    1 => ['nombre' => 'AZCAPOTZALCO', 'corta' => 'AZC'],
    2 => ['nombre' => 'IZTAPALAPA',   'corta' => 'IZT'],
    3 => ['nombre' => 'XOCHIMILCO',   'corta' => 'XOC'],
    4 => ['nombre' => 'CUAJIMALPA',   'corta' => 'CUA'],
    5 => ['nombre' => 'LERMA',        'corta' => 'LER'],
];

// Guardar catálogo válido en sesión para que cambiolic_inf.php valide sin reconsultar la BD
$planesPermitidos = [];
foreach ($planes as $plan) {
    $uKey = $plan['idunidad'];
    if (!isset($unidades[$uKey])) {
        continue;
    }
    $clave = sprintf('%d;%d;%d', $plan['idunidad'], $plan['divdircoorid'], $plan['planid']);
    $planesPermitidos[$clave] = [
        'idunidad'     => $plan['idunidad'],
        'divdircoorid' => $plan['divdircoorid'],
        'planid'       => $plan['planid'],
        'unidad_nom'   => $unidades[$uKey]['nombre'],
        'descripcion'  => $plan['descripcion'],
    ];
}
$_SESSION['planes_permitidos'] = $planesPermitidos;

$csrfTokenRaw = (string)($_SESSION['csrf_token'] ?? '');
echo pcse(0, 0, $csrfTokenRaw, [], $cspNonceRaw);

$esc       = static fn(string $texto): string => htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$csrfToken = $esc($csrfTokenRaw);
$cspNonce  = $esc($cspNonceRaw);
?>
<div class="contenido-int">
  <div>&nbsp;</div>
  <div class="row g-5">
    <div class="md:col-9"> 
      <!----------------->
      <div>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"> <a class="breadcrumb-link" href="index.php">CSE</a> </li>
            <li class="breadcrumb-divider">›</li>
            <li class="breadcrumb-item"> <a class="breadcrumb-link" href="#">Lic</a> </li>
            <li class="breadcrumb-divider">›</li>
            <li class="breadcrumb-item" aria-current="page"> <a class="breadcrumb-link" href="tramites_lic.php">Tr&aacute;mites</a> </li>
            <li class="breadcrumb-divider">›</li>
            <li class="breadcrumb-item" aria-current="page"> <a class="breadcrumb-link active" href="#">Cambio de carrera, divisi&oacute;n y/o unidad </a> </li>
          </ol>
        </nav>
      </div>
      <!----------------->
      <div>&nbsp;</div>
      <hr class="my-4">
      <div>&nbsp;</div>
      <!----------------->
      <h6 class="pb-4 mb-4 subtitulo-rojo">
      Cambio de carrera, divisi&oacute;n y/o unidad
      </h6>
      <article class="blog-post"> 
        <!------------------------------->
        <div class="mb-3" align="center">Por favor seleccione una opci&oacute;n:</div>
        <form name="cambiolic" method="POST" id="cambiolic" novalidate>
          <input type="hidden" name="csrf_token" id="csrf_token" value="<?= $csrfToken ?>">
          <div class="row g-3"> 
            <!------------------------------->
            <div class="col-12 py-4">
              <label for="carrerao" class="form-label">Licenciatura origen:</label>
              <select class="form-control" id="carrerao" name="carrerao" required>
                <option value="">Seleccione una opción...</option>
                <?php foreach ($planes as $plan):
                    $uKey = $plan['idunidad'];
                    if (!isset($unidades[$uKey])) {
                        continue;
                    }
                    $valunidad  = $unidades[$uKey]['nombre'];
                    $valunidadc = $unidades[$uKey]['corta'];
                    $valAttr    = sprintf(
                        '%d;%d;%d;%s;%s',
                        $plan['idunidad'],
                        $plan['divdircoorid'],
                        $plan['planid'],
                        $valunidad,
                        $plan['descripcion']
                    );
                ?>
                <option value="<?= $esc($valAttr) ?>">
                <?= $esc($valunidadc . ' - ' . $plan['descripcion']) ?>
                </option>
                <?php endforeach; ?>
              </select>
            </div>
            <!-------------------------------> 
            <div class="col-12 py-4">
              <label for="carrerad" class="form-label">Licenciatura destino:</label>
              <select class="form-control" id="carrerad" name="carrerad" required>
                <option value="">Seleccione una opción...</option>
                <?php foreach ($planes as $plan):
                    $uKey = $plan['idunidad'];
                    if (!isset($unidades[$uKey])) {
                        continue;
                    }
                    $valunidad  = $unidades[$uKey]['nombre'];
                    $valunidadc = $unidades[$uKey]['corta'];
                    $valAttr    = sprintf(
                        '%d;%d;%d;%s;%s',
                        $plan['idunidad'],
                        $plan['divdircoorid'],
                        $plan['planid'],
                        $valunidad,
                        $plan['descripcion']
                    );
                ?>
                <option value="<?= $esc($valAttr) ?>">
                <?= $esc($valunidadc . ' - ' . $plan['descripcion']) ?>
                </option>
                <?php endforeach; ?>
              </select>
            </div>
            <!-------------------------------> 
          </div>
          <div>&nbsp;</div>
          <div align="center">
            <button id="btnRevisarLineamientos" class="w-50 btn-solid theme-primary btn-lg" type="submit">Revisar lineamientos</button>
          </div>
        </form>
        <div>&nbsp;</div>
        <hr class="my-4">
        <!------------------------------->
        <div id="cambiolic_inf" aria-live="polite"></div>
        <!-------------------------------> 
      </article>
    </div>
    <!-----------------------------> 
    <!--------Divisiones-----------> 
    <!----------------------------->
    <div class="md:col-3">
      <div class="position-sticky" style="top: 2rem;">
        <div align="center">
          <div class="col-12 texto-rojo">Oferta de cupos</div>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-danger btn-lg" style="background-color: #CD032E; border-color: #CD032E;" role="button" href="./cambiolic/cupos/cazcapotzalco.pdf" target="_blank" rel="noopener noreferrer">Azcapotzalco</a>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-success btn-lg" style="background-color: #57A519; border-color: #57A519;" role="button" href="./cambiolic/cupos/ciztapalapa.pdf" target="_blank" rel="noopener noreferrer">Iztapalapa</a>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" style="background-color: #0072CE; border-color: #0072CE;" role="button" href="./cambiolic/cupos/cxochimilco.pdf" target="_blank" rel="noopener noreferrer">Xochimilco</a>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-danger btn-lg" style="background-color: #F08200; border-color: #F08200;" role="button" href="./cambiolic/cupos/ccuajimalpa.pdf" target="_blank" rel="noopener noreferrer">Cuajimalpa</a>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-accent btn-lg" style="background-color: #AD25A8; border-color: #AD25A8;" role="button" href="./cambiolic/cupos/clerma.pdf" target="_blank" rel="noopener noreferrer">Lerma</a> </div>
      </div>
    </div>
  </div>
</div>
<?php
echo fcse(0, 1);
?>
<script nonce="<?= $cspNonce ?>">
$(function() {
  const $form = $("#cambiolic");
  const $origen = $("#carrerao");
  const $destino = $("#carrerad");
  const $btn = $("#btnRevisarLineamientos");
  const $resultado = $("#cambiolic_inf");
  let peticionEnCurso = null;

  $form.on("submit", function(e) {
    e.preventDefault();

    const carreraov = ($origen.val() || "").trim();
    const carreradv = ($destino.val() || "").trim();
    const csrfToken = $('meta[name="csrf-token"]').attr("content") || $("#csrf_token").val();

    if (!carreraov || carreraov === "0") {
      $resultado.html('<div class="col-12 texto-rojo" align="center">Favor de seleccionar una licenciatura origen.</div>');
      $origen.trigger("focus");
      return;
    }
    if (!carreradv || carreradv === "0") {
      $resultado.html('<div class="col-12 texto-rojo" align="center">Favor de seleccionar una licenciatura destino.</div>');
      $destino.trigger("focus");
      return;
    }
    if (carreraov === carreradv) {
      $resultado.html('<div class="col-12 texto-rojo" align="center">La licenciatura origen y destino deben ser diferentes.</div>');
      $destino.trigger("focus");
      return;
    }

    if (peticionEnCurso && peticionEnCurso.readyState !== 4) {
      peticionEnCurso.abort();
    }

    peticionEnCurso = $.ajax({
      url: "cambiolic_inf.php",
      type: "POST",
      dataType: "html",
      timeout: 15000,
      headers: {
        "X-CSRF-Token": csrfToken,
        "X-Requested-With": "XMLHttpRequest"
      },
      data: {
        carrerao: carreraov,
        carrerad: carreradv,
        csrf_token: csrfToken
      },
      beforeSend: function() {
        $btn.prop("disabled", true).text("Consultando...");
        $resultado.html('<div class="col-12 text-center">Cargando lineamientos...</div>');
      },
      success: function(response) {
        $resultado.html(response);
      },
      error: function(xhr, status) {
        if (status === "abort") {
          return;
        }
        const msg = (xhr.status === 403)
          ? "Sesión expirada. Por favor recarga la página."
          : "Ocurrió un error al cargar la información.";
        $resultado.html('<div class="col-12 texto-rojo" align="center">' + msg + '</div>');
      },
      complete: function() {
        $btn.prop("disabled", false).text("Revisar lineamientos");
        peticionEnCurso = null;
      }
    });
  });
});
</script>
</body></html>