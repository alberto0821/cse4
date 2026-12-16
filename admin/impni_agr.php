<?php
declare(strict_types=1);

// 1. Cargar librería ANTES de iniciar sesión para usar el mismo nombre de cookie (__Host-CSESESSID / CSESESSID)
require_once __DIR__ . "/../conex/lib.php";

iniciar_sesion_segura();
$cspNonce = obtener_csp_nonce();
enviar_cabeceras_seguridad($cspNonce);

// 2. Verificar sesión autenticada, consistencia de huella y permisos de menú
$sesionInfo   = verificar_sesion_cse(1, ['impni.php', 'impni_rev.php', 'impni_agr.php'], true);
$menuAgrupado = $sesionInfo['menu'];

$esc             = static fn(string $texto): string => htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$csrfTokenRaw    = (string)($_SESSION['csrf_token'] ?? '');
$csrfTokenSeguro = $esc($csrfTokenRaw);
$nonceSeguro     = $esc($cspNonce);

$renderizarAviso = static function (string $mensajeHtml, string $tituloHtml = 'Aviso') use ($csrfTokenRaw, $menuAgrupado, $cspNonce): never {
    echo pcse(1, 1, $csrfTokenRaw, $menuAgrupado, $cspNonce);
    ?>
<div class="subtitulo-rojo" align="center"><?= $tituloHtml ?></div>
<div class="row g-3" align="left">
  <div>&nbsp;</div>
  <div>&nbsp;</div>
  <div class="h4" align="center"><?= $mensajeHtml ?></div>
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

// 3. Validar método POST, origen, token CSRF y matrícula recibida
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

$matri = trim((string)($_POST['matri'] ?? ($_POST['matricula'] ?? '')));
if (!preg_match('/^\d{6,12}$/', $matri)) {
    $renderizarAviso('La matr&iacute;cula proporcionada no es v&aacute;lida.');
}

// 4. Consultar catálogo de planes de estudio
require_once __DIR__ . "/../conex/cnnServEsc.php";

$conectID = null;
$stmt     = null;
$errorBD  = false;
$planes   = [];

try {
    $conectID = crearConexionEsc();
    if (!($conectID instanceof mysqli)) {
        throw new RuntimeException('No se pudo conectar a Servicios Escolares.');
    }

    mysqli_set_charset($conectID, 'utf8mb4');

    $sqlPlanes = "SELECT planid, descripcion,
                         CASE WHEN idnivel = 1 THEN 'LIC - ' WHEN idnivel = 2 THEN 'POS - ' ELSE 'MOV - ' END AS alias
                  FROM plan
                  WHERE idunidad = 1 AND idnivel IS NOT NULL
                  ORDER BY idnivel, divdircoorid";
    $stmt = mysqli_prepare($conectID, $sqlPlanes);
    mysqli_stmt_execute($stmt);
    $resPlanes = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_assoc($resPlanes)) {
        $planes[] = $row;
    }
    mysqli_free_result($resPlanes);
    mysqli_stmt_close($stmt);
    $stmt = null;
} catch (Throwable $e) {
    error_log('Error en impni_agr.php: ' . $e->getMessage());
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

if (empty($planes)) {
    redirigir_error_cse(1, 101, 1, '../admin/impni.php');
}

$revniv  = substr($matri, 4, 1);
$revniv2 = substr($matri, 0, 1);

$acentos2       = ["ADMINISTRACION", "ECONOMIA", "INGENIERIA", "COMPUTACION", "ELECTRICA", "ELECTRONICA", "FISICA", "MECANICA", "METALURGICA", "QUIMICA", "SOCIOLOGIA", "DISENO", "MAESTRIA", "INFORMACION", "VISUALIZACION", "HISTORIOGRAFIA", "OPTIMIZACION", "INTERVENCION", "EDUCACION", "ETNOGRAFIA", "GESTION", "PLANEACION", "REHABILITACION", "RECUPERACION", "CONSERVACION", "CONTEMPORANEA", "POLITICAS", "POLITICA", "PUBLICO", "ELECTROMAGNETICA", "PLANIFICACION", "BIOCLIMATICO", "GRAFICA", "ASOCIACION"];
$cambioacentos2 = ["ADMINISTRACIÓN", "ECONOMÍA", "INGENIERÍA", "COMPUTACIÓN", "ELÉCTRICA", "ELECTRÓNICA", "FÍSICA", "MECÁNICA", "METALÚRGICA", "QUÍMICA", "SOCIOLOGÍA", "DISEÑO", "MAESTRÍA", "INFORMACIÓN", "VISUALIZACIÓN", "HISTORIOGRAFÍA", "OPTIMIZACIÓN", "INTERVENCIÓN", "EDUCACIÓN", "ETNOGRAFÍA", "GESTIÓN", "PLANEACIÓN", "REHABILITACIÓN", "RECUPERACIÓN", "CONSERVACIÓN", "CONTEMPORÁNEA", "POLÍTICAS", "POLÍTICA", "PÚBLICO", "ELECTROMAGNÉTICA", "PLANIFICACIÓN", "BIOCLIMÁTICO", "GRÁFICA", "ASOCIACIÓN"];

$matriEsc = $esc($matri);

echo pcse(1, 1, $csrfTokenRaw, $menuAgrupado, $cspNonce);
?>
<!------------------------>
<div class="subtitulo-rojo" align="center">Credencial Nuevo Ingreso (Cambio de Unidad, Movilidad, Postdoctorante)</div>
<div>&nbsp;</div>
<div id="impni_agr_inf" aria-live="polite"></div>
<form enctype="multipart/form-data" action="impni_agr_gen.php" name="actalum" method="POST" id="actalum" novalidate>
  <input type="hidden" name="csrf_token" value="<?= $csrfTokenSeguro ?>">
  <div>&nbsp;</div>
  <div class="row">
    <div align="center" style="color: green;"><strong>En el caso de alumnos de cambio de unidad y movilidad, revisar su informaci&oacute;n en el SAE.</strong></div>
  </div>
  <div>&nbsp;</div>
  <div class="row">
    <div class="col-sm-4">
      <label for="matricula" class="form-label">Matr&iacute;cula:</label>
      <input type="text" name="matricula" id="matricula" value="<?= $matriEsc ?>" class="form-control" readonly>
    </div>
    <div class="col-sm-4">
      <label for="estado" class="form-label">Estado Acad&eacute;mico:</label>
      <select name="estado" id="estado" class="form-control" required>
        <option value="0" selected>Seleccione una opci&oacute;n:</option>
        <option value="1">Inscrito al trimestre</option>
        <option value="10">Inscrito en blanco</option>
        <option value="11">Aceptado nuevo ingreso</option>
      </select>
    </div>
    <div class="col-sm-4">
      <label for="division" class="form-label">Divisi&oacute;n:</label>
      <select name="division" id="division" class="form-control" required>
        <option value="0" selected>Seleccione una opci&oacute;n:</option>
        <option value="1">CBI</option>
        <option value="2">CSH</option>
        <option value="4">CAD</option>
        <option value="8">Movilidad</option>
      </select>
    </div>
  </div>
  <div>&nbsp;</div>
  <div class="row">
    <div class="col-sm-4">
      <label for="nombre" class="form-label">Nombres:</label>
      <input type="text" name="nombre" id="nombre" class="form-control" maxlength="100" required>
    </div>
    <div class="col-sm-4">
      <label for="appat" class="form-label">Apellido paterno:</label>
      <input type="text" name="appat" id="appat" class="form-control" maxlength="100" required>
    </div>
    <div class="col-sm-4">
      <label for="apmat" class="form-label">Apellido materno:</label>
      <input type="text" name="apmat" id="apmat" class="form-control" maxlength="100">
    </div>
  </div>
  <div>&nbsp;</div>
  <div class="row">
    <div class="col-sm-12" align="center">
      <label for="lic" class="form-label" style="display: block;">Nombre del plan:</label>
      <select name="lic" id="lic" class="form-control" required>
        <option value="0" selected>Seleccione una opci&oacute;n:</option>
        <?php foreach ($planes as $planRow):
            $planId   = (string)($planRow['planid'] ?? '');
            $planDesc = str_replace($acentos2, $cambioacentos2, (string)($planRow['descripcion'] ?? ''));
            $aliasStr = (string)($planRow['alias'] ?? '');
        ?>
        <option value="<?= $esc($planId . ';' . $planDesc) ?>"><?= $esc($aliasStr . $planId . ' - ' . $planDesc) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
  </div>
  <div>&nbsp;</div>
  <div class="row">
    <div align="center" style="color: green;"><strong>Si no aparece el plan de estudios en la lista anterior, favor de llenar los siguientes campos:</strong></div>
  </div>
  <div>&nbsp;</div>
  <div class="row">
    <div class="col-sm-3" align="center">
      <label for="lic2" class="form-label" style="display: block;">N&uacute;mero de plan (revisar en el SAE):</label>
      <input type="text" name="lic2" id="lic2" class="form-control" maxlength="20">
    </div>
    <div class="col-sm-9" align="center">
      <label for="lic3" class="form-label" style="display: block;">Nombre del plan:</label>
      <input type="text" name="lic3" id="lic3" class="form-control" maxlength="180">
    </div>
  </div>
  <div>&nbsp;</div>
  <div class="row">
    <div class="col-sm-4">
      <label for="motivo" class="form-label" style="display: block;">Tipo de credencial:</label>
      <select name="motivo" id="motivo" class="form-control" required>
        <option value="0" selected>Seleccione una opci&oacute;n:</option>
        <?php if ($revniv2 !== '9'): ?>
          <?php if ($revniv !== '8'): ?>
        <option value="1">Alumno de licenciatura</option>
        <option value="80">Movilidad de licenciatura</option>
          <?php else: ?>
        <option value="10">Alumno de posgrado</option>
        <option value="90">Movilidad de posgrado</option>
          <?php endif; ?>
        <?php else: ?>
        <option value="100">Estancia de investigaci&oacute;n</option>
        <option value="110">Estancia posdoctoral</option>
        <?php endif; ?>
      </select>
    </div>
    <div class="col-sm-4">
      <label for="sexo" class="form-label" style="display: block;">G&eacute;nero:</label>
      <select name="sexo" id="sexo" class="form-control" required>
        <option value="0" selected>Seleccione una opci&oacute;n:</option>
        <option value="1">Femenino</option>
        <option value="2">Masculino</option>
        <option value="3">Neutro</option>
      </select>
    </div>
    <div class="col-sm-4">
      <label class="form-label" for="nss" style="display: block;">NSS:</label>
      <input type="text" inputmode="numeric" maxlength="15" class="form-control" name="nss" id="nss">
      <div align="left" style="font-size: 10px;">N&uacute;mero de Seguridad Social</div>
    </div>
  </div>
  <div>&nbsp;</div>
  <div class="row">
    <div class="col-sm-4">
      <label for="nacional" class="form-label" style="display: block;">Nacionalidad:</label>
      <select name="nacional" id="nacional" class="form-control" required>
        <option value="0" selected>Seleccione una opci&oacute;n:</option>
        <option value="1">Mexicana</option>
        <option value="2">Extranjera</option>
      </select>
    </div>
    <div class="col-sm-4">
      <label for="fechnac" class="form-label" style="display: block;">Fecha de Nacimiento:</label>
      <input type="date" id="fechnac" class="form-control" name="fechnac" required>
    </div>
    <div class="col-sm-4">
      <label class="form-label" for="correo" style="display: block;">Correo Electr&oacute;nico:</label>
      <input type="email" class="form-control" name="correo" id="correo" maxlength="150" required>
    </div>
  </div>
  <div>&nbsp;</div>
  <div class="row">
    <div align="center" style="color: green;"><strong>Solo para los invitados y postdoctorantes es el inicio y fin de vigencia.</strong></div>
  </div>
  <div>&nbsp;</div>
  <div class="row">
    <div class="col-sm-6" align="center">
      <label class="form-label" for="vigencia53" style="display: block;">Fecha de inicio de vigencia:</label>
      <input type="date" id="vigencia53" class="form-control" name="vigencia53">
    </div>
    <div class="col-sm-6" align="center">
      <label class="form-label" for="vigencia63" style="display: block;">Fecha de fin de vigencia:</label>
      <input type="date" id="vigencia63" class="form-control" name="vigencia63">
    </div>
  </div>
  <div>&nbsp;</div>
  <input type="hidden" value="0" name="bandera" id="bandera">
  <div class="row">
    <div class="col-sm-6" align="center">
      <label class="form-label" for="foto">Fotograf&iacute;a</label>
      <input type="hidden" name="MAX_FILE_SIZE" value="3000000" />
      <input type="file" class="form-control" name="foto" id="foto" accept="image/jpeg, image/jpg" required>
      <div align="left" style="font-size: 12px;"><strong>Nota:</strong> La fotograf&iacute;a debe estar en formato JPG.<br/>
        Archivo menor a 3 Mb
      </div>
    </div>
    <div class="col-sm-6" align="center">
      <label class="form-label" for="firma">Firma</label>
      <input type="file" class="form-control" name="firma" id="firma" accept="image/jpeg, image/jpg" required>
      <div align="left" style="font-size: 12px;"><strong>Nota:</strong> La firma debe estar en formato JPG.<br/>
        Archivo menor a 3 Mb
      </div>
    </div>
  </div>
  <div>&nbsp;</div>
  <div>&nbsp;</div>
  <div class="row">
    <div class="col-sm-5">
      <button type="submit" id="btnRegistrarAgr" class="btn btn-success btn-lg" style="width: 300px;">Registrar</button>
    </div>
    <div class="col-sm-2">&nbsp;</div>
    <div class="col-sm-5">
      <a class="btn btn-primary btn-lg" style="width: 300px;" role="button" href="impni.php">Regresar</a>
    </div>
  </div>
</form>
<div>&nbsp;</div>
<div>&nbsp;</div>
<!------------------------>
<?php
echo fcse(1, 1);
?>
<!---------------------------------------------------------------------------------------------------------------------------->
<script nonce="<?= $nonceSeguro ?>">
document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("actalum");
  const contenedorRespuesta = document.getElementById("impni_agr_inf");
  const btnRegistrar = document.getElementById("btnRegistrarAgr");
  const textoBtnOriginal = btnRegistrar ? btnRegistrar.innerHTML : "";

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
    if (btnRegistrar) {
      btnRegistrar.disabled = false;
      btnRegistrar.innerHTML = textoBtnOriginal;
    }
  });

  if (form) {
    form.addEventListener("submit", function (e) {
      limpiarErrores();

      const regexInvalido = /["'*?¿¡!<>|%=(){}\[\]]|(?:<\s*script|<\s*iframe|\b(?:select|insert|update|delete|drop|alter|create|truncate|exec|union)\b)/i;

      const matricula = document.getElementById("matricula");
      const estado = document.getElementById("estado");
      const division = document.getElementById("division");
      const nombre = document.getElementById("nombre");
      const paterno = document.getElementById("appat");
      const materno = document.getElementById("apmat");
      const lic = document.getElementById("lic");
      const lic2 = document.getElementById("lic2");
      const lic3 = document.getElementById("lic3");
      const motivo = document.getElementById("motivo");
      const sexo = document.getElementById("sexo");
      const nss = document.getElementById("nss");
      const nacional = document.getElementById("nacional");
      const fechnac = document.getElementById("fechnac");
      const correo = document.getElementById("correo");
      const vigencia1 = document.getElementById("vigencia53");
      const vigencia2 = document.getElementById("vigencia63");
      const foto = document.getElementById("foto");
      const firma = document.getElementById("firma");

      const matriculav = matricula ? matricula.value.trim() : "";
      const nmat = matriculav.substring(0, 1);

      if (!/^\d{6,12}$/.test(matriculav)) {
        e.preventDefault();
        mostrarAlerta("Por favor, escriba una Matrícula válida (solo números).", matricula);
        return;
      }

      if (!estado || estado.value === "0") {
        e.preventDefault();
        mostrarAlerta("Por favor, selecciona un estado.", estado);
        return;
      }

      if (!division || division.value === "0") {
        e.preventDefault();
        mostrarAlerta("Por favor, selecciona una división.", division);
        return;
      }

      if (!nombre || nombre.value.trim() === "") {
        e.preventDefault();
        mostrarAlerta("Por favor, escriba el Nombre.", nombre);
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

      if (lic && lic.value === "0") {
        if (!lic2 || lic2.value.trim() === "") {
          e.preventDefault();
          mostrarAlerta("Por favor, ingrese un número de plan.", lic2);
          return;
        }
        if (!lic3 || lic3.value.trim() === "") {
          e.preventDefault();
          mostrarAlerta("Por favor, ingrese un nombre de plan.", lic3);
          return;
        }
      }

      if (!motivo || motivo.value === "0") {
        e.preventDefault();
        mostrarAlerta("Por favor, selecciona un tipo de credencial.", motivo);
        return;
      }

      if (!sexo || sexo.value === "0") {
        e.preventDefault();
        mostrarAlerta("Por favor, selecciona una opción de género.", sexo);
        return;
      }

      if (nss && nss.value.trim() !== "" && !/^\d{1,15}$/.test(nss.value.trim())) {
        e.preventDefault();
        mostrarAlerta("El NSS debe contener únicamente números.", nss);
        return;
      }

      if (!nacional || nacional.value === "0") {
        e.preventDefault();
        mostrarAlerta("Por favor, seleccione una opción de nacionalidad.", nacional);
        return;
      }

      if (!fechnac || fechnac.value.trim() === "") {
        e.preventDefault();
        mostrarAlerta("Por favor, seleccione la fecha de nacimiento.", fechnac);
        return;
      }

      const correov = correo ? correo.value.trim() : "";
      if (correov === "" || !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(correov)) {
        e.preventDefault();
        mostrarAlerta("Por favor, ingrese un correo electrónico válido.", correo);
        return;
      }

      if (nmat === "9") {
        if (!vigencia1 || vigencia1.value === "") {
          e.preventDefault();
          mostrarAlerta("Por favor, seleccione una fecha de inicio de vigencia.", vigencia1);
          return;
        }
        if (!vigencia2 || vigencia2.value === "") {
          e.preventDefault();
          mostrarAlerta("Por favor, seleccione una fecha de fin de vigencia.", vigencia2);
          return;
        }
        if (vigencia1.value >= vigencia2.value) {
          e.preventDefault();
          mostrarAlerta("La vigencia de inicio no puede ser mayor o igual a la fecha de fin.", vigencia1);
          return;
        }
      }

      // Validar Fotografía
      if (!foto || !foto.files || foto.files.length === 0) {
        e.preventDefault();
        mostrarAlerta("Por favor, seleccione una fotografía.", foto);
        return;
      }
      const archivoFoto = foto.files[0];
      const extFoto = archivoFoto.name.split(".").pop().toLowerCase();
      if (archivoFoto.size > 3000000) {
        e.preventDefault();
        mostrarAlerta("Foto de tamaño muy grande, favor de disminuir el tamaño.", foto);
        return;
      }
      if (archivoFoto.size < 100) {
        e.preventDefault();
        mostrarAlerta("Foto de tamaño muy pequeño, favor de revisar su archivo.", foto);
        return;
      }
      if (extFoto !== "jpg" && extFoto !== "jpeg") {
        e.preventDefault();
        mostrarAlerta("Formato no válido de la foto.", foto);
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
      if (archivoFirma.size > 3000000) {
        e.preventDefault();
        mostrarAlerta("Firma de tamaño muy grande, favor de disminuir el tamaño.", firma);
        return;
      }
      if (archivoFirma.size < 100) {
        e.preventDefault();
        mostrarAlerta("Firma de tamaño muy pequeño, favor de revisar su archivo.", firma);
        return;
      }
      if (extFirma !== "jpg" && extFirma !== "jpeg") {
        e.preventDefault();
        mostrarAlerta("Formato no válido de la firma.", firma);
        return;
      }

      if (!window.confirm("¿Confirma que desea registrar al alumno?")) {
        e.preventDefault();
        return;
      }

      if (btnRegistrar) {
        btnRegistrar.disabled = true;
        btnRegistrar.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>&nbsp;Registrando...';
      }
    });
  }
});
</script>
</body></html>