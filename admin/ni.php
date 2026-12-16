<?php
declare(strict_types=1);

if (!in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true)) {
    http_response_code(405);
    header('Allow: GET, HEAD');
    exit;
}

// 1. Cargar librería ANTES de iniciar sesión para usar el mismo nombre de cookie (__Host-CSESESSID / CSESESSID)
require_once __DIR__ . "/../conex/lib.php";

iniciar_sesion_segura();
$cspNonce = obtener_csp_nonce();
enviar_cabeceras_seguridad($cspNonce);

// 2. Verificar sesión autenticada, consistencia de huella y permisos activos
$paginaActual = basename((string)($_SERVER['SCRIPT_NAME'] ?? 'ni.php'));
$sesionInfo   = verificar_sesion_cse(1, [$paginaActual, 'ni.php'], true);
$menuAgrupado = $sesionInfo['menu'];

$esc = static fn(string $texto): string => htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$csrfTokenSeguro = $esc((string)($_SESSION['csrf_token'] ?? ''));

// Helper para sanitizar nombres de archivo y comprobar ruta real dentro del directorio permitido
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

// 3. Conexión segura y consulta a base de datos
require_once __DIR__ . "/../conex/cnnServEsc.php";

$conectID   = null;
$resultgrup = null;
$registros  = [];
$errorBD    = false;

try {
    $conectID = crearConexionEsc();
    if (!($conectID instanceof mysqli)) {
        throw new RuntimeException('No se pudo establecer conexión con la base de datos.');
    }

    mysqli_set_charset($conectID, 'utf8mb4');

    $consultagrup = "SELECT matricula, nombre, ap_pat, ap_mat, colaborador, band_rev, exti, extp 
                     FROM alumno_nix 
                     WHERE band_envio = 1 AND band_rev IS NULL AND tipo_lis IN (1, 2, 3) 
                     ORDER BY reg_envio ASC";

    $resultgrup = mysqli_query($conectID, $consultagrup);
    if ($resultgrup instanceof mysqli_result) {
        while ($rowgrup = mysqli_fetch_assoc($resultgrup)) {
            $registros[] = $rowgrup;
        }
    }
} catch (Throwable $e) {
    error_log('Error SQL en ni.php: ' . $e->getMessage());
    $errorBD = true;
} finally {
    if ($resultgrup instanceof mysqli_result) {
        mysqli_free_result($resultgrup);
    }
    if ($conectID instanceof mysqli) {
        mysqli_close($conectID);
    }
}

// 4. Redirección controlada hacia err_reg.php en caso de error BD o sin registros
if ($errorBD) {
    redirigir_error_cse(1, 100, 1, '../admin/index.php');
}

if (count($registros) === 0) {
    redirigir_error_cse(1, 101, 1, '../admin/index.php');
}

// Imprimir cabecera estándar de CSE con nivel 1 (../) y menú autenticado (1)
echo pcse(1, 1, (string)($_SESSION['csrf_token'] ?? ''), $menuAgrupado, $cspNonce);
?>
<div class="contenido-int">
<div class="row justify-content-center">
<div class="subtitulo-rojo">Alumnos que subieron su informaci&oacute;n:</div>
<div>&nbsp;</div>
   <div class="table-responsive">
          <table class="table md:table-stacked table-striped table-hover">
            <thead>
              <tr align="center">
                <th scope="col">Matr&iacute;cula - Nombre</th>
                <th scope="col">Identificaci&oacute;n</th>
                <th scope="col">Pago / Comprobante</th>
				<th scope="col">Acci&oacute;n</th>  
              </tr>
            </thead>
            <tbody>  
      <?php
      foreach ($registros as $i => $row) {
          $matriculaRaw = trim((string)($row['matricula'] ?? ''));
          $matriculaEsc = $esc($matriculaRaw);

          $nombreCompleto = trim(
              (string)($row['nombre'] ?? '') . ' ' .
              (string)($row['ap_pat'] ?? '') . ' ' .
              (string)($row['ap_mat'] ?? '')
          );
          $nombreEsc = $esc($nombreCompleto);

          $colab = (int)($row['colaborador'] ?? 0);
          $claseFila = match ($colab) {
              1       => 'theme-success theme-contrast',
              2       => 'theme-primary theme-contrast',
              3       => 'theme-accent theme-contrast',
              4       => 'theme-warning theme-contrast',
              default => 'theme-secondary theme-contrast',
          };

          $archivoIden = $resolverArchivoSeguro(__DIR__ . '/Identificacion', $matriculaRaw, (string)($row['exti'] ?? ''));
          $archivoPago = $resolverArchivoSeguro(__DIR__ . '/Pagos', $matriculaRaw, (string)($row['extp'] ?? ''));
          $formId      = 'ingreso_' . $i;
          ?>
		  <tr class="<?= $claseFila ?>" align="center">
                <td data-cell="Matr&iacute;cula - Nombre"><?= $matriculaEsc . " - " . $nombreEsc ?></td>
                <td data-cell="Identificaci&oacute;n">
				<?php if ($archivoIden !== ''): ?>
              <img src="./Identificacion/<?= $esc($archivoIden) ?>" alt="Identificaci&oacute;n <?= $matriculaEsc ?>" class="iden" width="80" height="80" loading="lazy">
            <?php else: ?>
              <span class="text-muted">Archivo no v&aacute;lido</span>
            <?php endif; ?>	
			    </td>
                <td data-cell="Pago / Comprobante">
				 <?php if ($archivoPago !== ''): ?>
              <img src="./Pagos/<?= $esc($archivoPago) ?>" alt="Pago <?= $matriculaEsc ?>" class="pago" width="150" height="80" loading="lazy">
            <?php else: ?>
              <span class="text-muted">Archivo no v&aacute;lido</span>
            <?php endif; ?>	
			    </td>
				<td data-cell="Acci&oacute;n">
				<form action="ni_rev.php" name="<?= $formId ?>" method="POST" id="<?= $formId ?>">
              <input type="hidden" name="csrf_token" value="<?= $csrfTokenSeguro ?>">
              <input type="hidden" name="accion_rev" value="mostrar">
              <input type="hidden" name="matricula" value="<?= $matriculaEsc ?>">
              <button type="submit" class="w-50 btn-solid theme-success"><i class="bi bi-arrow-right-square"></i>&nbsp;Revisar</button>
            </form>	
			    </td>
		  </tr>
      <?php
      }
      ?>
      </tbody>
    </table>
  </div>
</div>
	  </div>


<?php
echo fcse(1, 0);