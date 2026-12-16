<?php
declare(strict_types=1);

require_once "../conex/lib.php";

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

// 1. Verificar sesión autenticada y consistencia de huella (IP y User-Agent)
$uaActual = hash('sha256', (string)($_SERVER['HTTP_USER_AGENT'] ?? ''));
if (
    ($_SESSION['Usuario'] ?? '') !== 'sesion iniciada' ||
    empty($_SESSION['Economico']) ||
    ($_SESSION['IP'] ?? '') !== ($_SERVER['REMOTE_ADDR'] ?? '') ||
    !hash_equals((string)($_SESSION['UA'] ?? ''), $uaActual)
) {
    redirigirSalida();
}

// 2. Verificar que el usuario tenga permisos activos para acceder a esta página
$paginaActual = basename((string)($_SERVER['SCRIPT_NAME'] ?? 'certit.php'));
$tienePermiso = false;
$menuAgrupado = [];

if (!empty($_SESSION['MenuOpciones']) && is_array($_SESSION['MenuOpciones'])) {
    foreach ($_SESSION['MenuOpciones'] as $opcion) {
        if (!is_array($opcion)) {
            continue;
        }
        $urlOpcion  = trim((string)($opcion['url'] ?? ''));
        $rutaLimpia = basename((string)parse_url($urlOpcion, PHP_URL_PATH));

        if ($rutaLimpia !== '' && strcasecmp($rutaLimpia, $paginaActual) === 0) {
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
            'url'    => $urlOpcion !== '' ? $urlOpcion : '#',
            'icono'  => (string)($opcion['icono'] ?? ''),
        ];
    }
}

if (!$tienePermiso) {
    redirigirSalida();
}

$csrfTokenSeguro = htmlspecialchars((string)($_SESSION['csrf_token'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$nonceSeguro     = htmlspecialchars($cspNonce, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

echo pcse(1, 1, (string)($_SESSION['csrf_token'] ?? ''), $menuAgrupado, $cspNonce);
?>
<div class="contenido-int">
  <div>&nbsp;</div>
  <div class="row g-5">
    <div class="md:col-12"> 
      <!----------------->
      <div>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"> <a class="breadcrumb-link" href="index.php">CSE</a> </li>
            <li class="breadcrumb-divider">›</li>
            <li class="breadcrumb-item"> <a class="breadcrumb-link" href="#">Egre</a> </li>
            <li class="breadcrumb-divider">›</li>
            <li class="breadcrumb-item" aria-current="page"> <a class="breadcrumb-link" href="tramites_egre.php">Tr&aacute;mites</a> </li>
            <li class="breadcrumb-divider">›</li>
            <li class="breadcrumb-item" aria-current="page"> <a class="breadcrumb-link active" href="#">Seguimiento certificado, t&iacute;tulo o grado </a> </li>
          </ol>
        </nav>
      </div>
      <!----------------->
      <div>&nbsp;</div>
      <hr class="my-4">
      <div>&nbsp;</div>
      <!----------------->
      <h4 class="pb-4 mb-4 subtitulo-rojo"> Certificado Total, T&iacute;tulo o Grado Acad&eacute;mico </h4>
      <div>&nbsp;</div>
      <!-------------------------------> 
		<div align="center">
      <p class="d-inline-flex gap-1">
        <button class="btn-solid theme-primary" type="button" data-bs-toggle="collapse" data-bs-target="#multiCollapseExample1" aria-expanded="false" aria-controls="multiCollapseExample1">Consultar</button>
        <button class="btn-solid theme-primary" type="button" data-bs-toggle="collapse" data-bs-target="#multiCollapseExample2" aria-expanded="false" aria-controls="multiCollapseExample2">Subir archivo</button>
        <button class="btn-solid theme-primary" type="button" data-bs-toggle="collapse" data-bs-target="#multiCollapseExample3" aria-expanded="false" aria-controls="multiCollapseExample3">Hist&oacute;rico</button>		  
      </p>
			</div>

      <!-- PANEL 1: CONSULTAR / AÑADIR / EDITAR / ELIMINAR -->
      <div class="collapse multi-collapse" id="multiCollapseExample1">
        <div class="card card-body">
          <form action="certit_info.php" method="POST" name="formatotitulos" id="formatotitulos" novalidate>
            <input type="hidden" name="csrf_token" value="<?= $csrfTokenSeguro ?>">
            <input type="hidden" name="modo" value="matricula">

            <div class="form-field">
              <label for="numeco_mat" class="form-label">Matr&iacute;cula</label>
              <input
                type="text"
                inputmode="numeric"
                pattern="[0-9]{6,12}"
                maxlength="12"
                class="form-control"
                id="numeco_mat"
                name="numeco"
                placeholder="Solo n&uacute;meros, sin espacios"
                autocomplete="off"
                required
              >
              <div class="form-text">Por favor, ingresa una Matr&iacute;cula (solo d&iacute;gitos).</div>
            </div>
            <div>&nbsp;</div>

            <div class="form-field">
              <label for="accion_mat" class="form-label">Acci&oacute;n</label>
              <select class="form-control" id="accion_mat" name="accion" required>
                <option value="0" selected>Seleccione</option>
                <option value="1">Consultar</option>
                <option value="2">A&ntilde;adir</option>
                <option value="3">Editar</option>
                <option value="4">Eliminar (Baja a Hist&oacute;rico)</option>
              </select>
              <div class="form-text"></div>
            </div>
            <div>&nbsp;</div>

            <div class="form-field">
              <label for="db_mat" class="form-label">Origen de los datos</label>
              <select class="form-control" id="db_mat" name="db" required>
                <option value="0" selected>Seleccione</option>
                <option value="1">Certificados</option>
                <option value="2">T&iacute;tulos</option>
                <option value="3">Ambos</option>
              </select>
              <div class="form-text"></div>
            </div>
            <div>&nbsp;</div>
            <div>&nbsp;</div>

            <div align="center">
              <div class="row" align="center">
                <div class="sm:col-6 p-3 mx-auto">
                  <button type="submit" id="btnEnviarMat" class="w-50 btn-solid theme-success"><i class="bi bi-arrow-right-square"></i>&nbsp;Enviar</button>
                </div>
                <div class="sm:col-6 p-3 mx-auto">
                  <button type="reset" id="btnLimpiarMat" class="w-50 btn-solid theme-primary"><i class="bi bi-eraser"></i>&nbsp;Limpiar</button>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>

      <!-- PANEL 2: SUBIR ARCHIVO TXT MASIVO -->
      <div class="collapse multi-collapse" id="multiCollapseExample2">
        <div class="card card-body"> 
          <div class="texto-rojo" align="center">Selecciona el archivo para actualizar</div>
          <div>&nbsp;</div>
          <form action="certit_info.php" enctype="multipart/form-data" method="POST" name="formatotitulosa" id="formatotitulosa" novalidate>
            <input type="hidden" name="csrf_token" value="<?= $csrfTokenSeguro ?>">
            <input type="hidden" name="modo" value="archivo">
            <input type="hidden" name="MAX_FILE_SIZE" value="30000">

            <div class="form-field">
              <label for="userfile" class="form-label">Archivo a subir</label>
              <input class="form-control" id="userfile" name="userfile" type="file" accept=".txt,text/plain" required>
              <div class="form-text">Recuerde que el archivo debe de ser de texto (.txt)</div>
            </div>
            <div>&nbsp;</div>

            <div class="form-field">
              <label for="db" class="form-label">Tipo de archivo</label>
              <select class="form-control" id="db" name="db" required>
                <option value="0" selected>Seleccione una opci&oacute;n</option>
                <option value="1">Certificados</option>
                <option value="2">T&iacute;tulos</option>
              </select>
              <div class="form-text"></div>
            </div>
            <div>&nbsp;</div>

            <div class="form-field">
              <label for="opcion" class="form-label">Contenido del archivo</label>
              <select class="form-control" id="opcion" name="opcion" required>
                <option value="0" selected>Seleccione una opci&oacute;n</option>
                <option value="a">a) Matr&iacute;cula, Oficio de env&iacute;o, Fecha de env&iacute;o / Matr&iacute;cula, C&eacute;dula, Oficio de env&iacute;o, fecha de env&iacute;o, fecha de firma</option>
                <option value="b">b) Matr&iacute;cula, Fecha de Recibido, Oficio de Recibido</option>
                <option value="c">c) Matr&iacute;cula, Fecha de Entrega</option>
              </select>
              <div class="form-text">Dependiendo de los datos que tenga su archivo, seleccione una opci&oacute;n.</div>
            </div>
            <div>&nbsp;</div>

            <div class="form-field">
              <label for="tipo" class="form-label">Grado (Solo aplica para opci&oacute;n b):</label>
              <select class="form-control" id="tipo" name="tipo" disabled>
                <option value="0" selected>Seleccione una opci&oacute;n</option>
                <option value="lic">Licenciatura</option>
                <option value="esp">Especializaci&oacute;n</option>
                <option value="mae">Maestr&iacute;a</option>
                <option value="doc">Doctorado</option>
              </select>
              <div class="form-text">Dependiendo de los datos que tenga su archivo, seleccione una opci&oacute;n.</div>
            </div>
            <div>&nbsp;</div>

            <div align="left">
              <p><strong><em>Notas:</em></strong></p>
              <p>1. En el nombre del archivo no debe llevar espacios, acentos o caracteres especiales.</p>
              <p>2. El archivo debe estar en formato TEXTO delimitado por TABULACIONES.</p>
              <p>3. Las fechas deben de ir en el formato aaaa/mm/dd.</p>
              <p>4. El archivo TXT NO DEBE tener la LINEA DE ENCABEZADO (1a. l&iacute;nea).</p>
            </div>
            <div>&nbsp;</div>

            <div align="center">
              <div class="row" align="center">
                <div class="sm:col-6 p-3 mx-auto">
                  <button type="submit" id="btnSubir" class="w-50 btn-solid theme-success"><i class="bi bi-arrow-right-square"></i>&nbsp;Subir</button>
                </div>
                <div class="sm:col-6 p-3 mx-auto">
                  <button type="reset" id="btnLimpiar" class="w-50 btn-solid theme-primary"><i class="bi bi-eraser"></i>&nbsp;Limpiar</button>
                </div>
              </div>
            </div>
          </form>
        </div> 
      </div>

      <!-- PANEL 3: CONSULTA HISTÓRICO -->
      <div class="collapse multi-collapse" id="multiCollapseExample3">
        <div class="card card-body">
          <form action="certit_info.php" method="POST" name="formatotitulosh" id="formatotitulosh" novalidate>
            <input type="hidden" name="csrf_token" value="<?= $csrfTokenSeguro ?>">
            <input type="hidden" name="modo" value="historico">

            <div class="form-field">
              <label for="numeco_hist" class="form-label">Matr&iacute;cula</label>
              <input
                type="text"
                inputmode="numeric"
                pattern="[0-9]{6,12}"
                maxlength="12"
                class="form-control"
                id="numeco_hist"
                name="numeco"
                placeholder="Solo n&uacute;meros, sin espacios"
                autocomplete="off"
                required
              >
              <div class="form-text">Por favor, ingresa una Matr&iacute;cula (solo d&iacute;gitos).</div>
            </div>
            <div>&nbsp;</div>

            <div class="form-field">
              <label for="db_hist" class="form-label">Origen de los datos</label>
              <select class="form-control" id="db_hist" name="db" required>
                <option value="0" selected>Seleccione</option>
                <option value="1">Certificados</option>
                <option value="2">T&iacute;tulos</option>
                <option value="3">Ambos</option>
              </select>
              <div class="form-text"></div>
            </div>
            <div>&nbsp;</div>

            <div align="center">
              <div class="row" align="center">
                <div class="sm:col-6 p-3 mx-auto">
                  <button type="submit" id="btnEnviarHist" class="w-50 btn-solid theme-success"><i class="bi bi-arrow-right-square"></i>&nbsp;Enviar</button>
                </div>
                <div class="sm:col-6 p-3 mx-auto">
                  <button type="reset" id="btnLimpiarHist" class="w-50 btn-solid theme-primary"><i class="bi bi-eraser"></i>&nbsp;Limpiar</button>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>

      <!------------------->
      <div>&nbsp;</div>
      <hr class="my-4">
      <div>&nbsp;</div>
      <!------------------------------->
      <div id="certit_inf" aria-live="polite"></div>
      <!-------------------------------> 
    </div>
  </div>
</div>
<?php
echo fcse(1, 1);
?>
<script nonce="<?= $nonceSeguro ?>">
document.addEventListener("DOMContentLoaded", function() {
  const contenedorRespuesta = document.getElementById("certit_inf");

  /**
   * Crea un banner de alerta sin alterar las clases de los <div> existentes de Bootstrap 6.
   */
  function crearBannerAlerta(texto, tipoAlerta = "danger") {
    const div = document.createElement("div");
    div.className = `alert alert-${tipoAlerta} text-center`;
    div.setAttribute("role", "alert");

    const strong = document.createElement("strong");
    strong.textContent = texto;
    div.appendChild(strong);
    return div;
  }

  /**
   * Limpia marcas visuales y mensajes de error previos en los formularios.
   */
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

  /**
   * Muestra la leyenda de error tanto en el contenedor principal como dentro del formulario
   * y en el campo específico, desplegando el panel y seleccionando/enfocando el campo.
   */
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

    const aplicarFocoYEstilo = () => {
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
      if (typeof elemento.select === "function" && elemento.tagName === "INPUT" && elemento.type === "text") {
        elemento.select();
      }
    };

    const collapseEl = elemento.closest(".collapse");
    if (collapseEl && !collapseEl.classList.contains("show")) {
      collapseEl.classList.add("show");
      const triggerBtn = document.querySelector(`[data-bs-target="#${collapseEl.id}"]`);
      if (triggerBtn) {
        triggerBtn.setAttribute("aria-expanded", "true");
      }
      setTimeout(aplicarFocoYEstilo, 50);
    } else {
      aplicarFocoYEstilo();
    }
  }

  // Limpiar automáticamente el estado inválido del campo cuando el usuario lo modifica
  document.addEventListener("input", function(e) {
    const el = e.target;
    if (el && el.classList && el.classList.contains("is-invalid")) {
      el.classList.remove("is-invalid");
      el.removeAttribute("aria-invalid");
      el.style.borderColor = "";
      el.style.boxShadow = "";
      const formText = el.closest(".form-field")?.querySelector(".form-text[data-texto-original]");
      if (formText) {
        formText.textContent = formText.getAttribute("data-texto-original");
        formText.classList.remove("text-danger", "fw-bold");
      }
    }
  });

  document.addEventListener("change", function(e) {
    const el = e.target;
    if (el && el.classList && el.classList.contains("is-invalid")) {
      el.classList.remove("is-invalid");
      el.removeAttribute("aria-invalid");
      el.style.borderColor = "";
      el.style.boxShadow = "";
      const formText = el.closest(".form-field")?.querySelector(".form-text[data-texto-original]");
      if (formText) {
        formText.textContent = formText.getAttribute("data-texto-original");
        formText.classList.remove("text-danger", "fw-bold");
      }
    }
  });

  async function enviarFormularioAjax(formElement, btnSubmit) {
    limpiarErrores(formElement);
    const htmlBtnOriginal = btnSubmit ? btnSubmit.innerHTML : "";
    if (btnSubmit) {
      btnSubmit.disabled = true;
      btnSubmit.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>&nbsp;Procesando...';
    }

    try {
      const formData = new FormData(formElement);
      const response = await fetch(formElement.getAttribute("action"), {
        method: "POST",
        body: formData,
        credentials: "same-origin",
        headers: {
          "X-Requested-With": "XMLHttpRequest"
        }
      });

      const contentType = response.headers.get("Content-Type") || "";

      if (contentType.includes("application/json")) {
        const data = await response.json();
        const campoServidor = data.campo ? formElement.querySelector(`[name="${data.campo}"]`) : null;
        marcarCampoFaltante(
          campoServidor,
          data.mensaje || "Faltan datos obligatorios en el formulario.",
          data.tipo || "danger",
          formElement
        );
        return;
      }

      const htmlRespuesta = await response.text();
      if (contenedorRespuesta) {
        contenedorRespuesta.innerHTML = response.ok
          ? htmlRespuesta
          : (htmlRespuesta || '<div class="alert alert-danger text-center" role="alert"><strong>Ocurri&oacute; un error al procesar la solicitud.</strong></div>');
        contenedorRespuesta.scrollIntoView({ behavior: "smooth", block: "nearest" });
      }
    } catch (err) {
      marcarCampoFaltante(null, "Error de comunicación con el servidor. Intente nuevamente.", "danger", formElement);
    } finally {
      if (btnSubmit) {
        btnSubmit.disabled = false;
        btnSubmit.innerHTML = htmlBtnOriginal;
      }
    }
  }

  // ---------------------------------------------------------------------------
  // 1. Formulario Consultar / Añadir / Editar / Eliminar
  // ---------------------------------------------------------------------------
  const formMat   = document.getElementById("formatotitulos");
  const numecoMat = document.getElementById("numeco_mat");
  const accionMat = document.getElementById("accion_mat");
  const dbMat     = document.getElementById("db_mat");
  const btnLimpiarMat = document.getElementById("btnLimpiarMat");

  if (btnLimpiarMat) {
    btnLimpiarMat.addEventListener("click", function() {
      if (contenedorRespuesta) contenedorRespuesta.innerHTML = "";
      limpiarErrores(formMat);
    });
  }

  if (formMat) {
    formMat.addEventListener("submit", function(e) {
      e.preventDefault();
      if (contenedorRespuesta) contenedorRespuesta.innerHTML = "";

      const matVal    = numecoMat.value.trim();
      const accionVal = accionMat.value;
      const dbVal     = dbMat.value;

      if (matVal === "") {
        marcarCampoFaltante(numecoMat, "Favor de ingresar la Matrícula.", "danger", formMat);
        return;
      }

      if (!/^\d{6,12}$/.test(matVal)) {
        marcarCampoFaltante(numecoMat, "La Matrícula debe contener únicamente entre 6 y 12 dígitos numéricos.", "danger", formMat);
        return;
      }

      if (!["1", "2", "3", "4"].includes(accionVal)) {
        marcarCampoFaltante(accionMat, "Favor de seleccionar la Acción que desea realizar.", "danger", formMat);
        return;
      }

      if (!["1", "2", "3"].includes(dbVal)) {
        marcarCampoFaltante(dbMat, "Favor de seleccionar el Origen de los datos (Certificados, Títulos o Ambos).", "danger", formMat);
        return;
      }

      if (accionVal === "3" && dbVal === "3") {
        marcarCampoFaltante(dbMat, "Para Editar solamente puede seleccionar Certificados o Títulos, no Ambos.", "danger", formMat);
        return;
      }

      if (accionVal === "4" && !window.confirm(`¿Confirma que desea dar de baja la matrícula ${matVal} y transferirla al histórico?`)) {
        return;
      }

      enviarFormularioAjax(formMat, document.getElementById("btnEnviarMat"));
    });
  }

  // ---------------------------------------------------------------------------
  // 2. Formulario Subir Archivo TXT
  // ---------------------------------------------------------------------------
  const formArch   = document.getElementById("formatotitulosa");
  const archivo    = document.getElementById("userfile");
  const dbArch     = document.getElementById("db");
  const opcionArch = document.getElementById("opcion");
  const tipoArch   = document.getElementById("tipo");
  const btnLimpiarArch = document.getElementById("btnLimpiar");

  if (opcionArch && tipoArch) {
    opcionArch.addEventListener("change", function() {
      if (this.value === "b") {
        tipoArch.disabled = false;
      } else {
        tipoArch.value = "0";
        tipoArch.disabled = true;
        tipoArch.classList.remove("is-invalid");
        tipoArch.removeAttribute("aria-invalid");
        tipoArch.style.borderColor = "";
        tipoArch.style.boxShadow = "";
      }
    });
  }

  if (btnLimpiarArch) {
    btnLimpiarArch.addEventListener("click", function() {
      if (contenedorRespuesta) contenedorRespuesta.innerHTML = "";
      limpiarErrores(formArch);
      if (tipoArch) {
        tipoArch.value = "0";
        tipoArch.disabled = true;
      }
    });
  }

  if (formArch) {
    formArch.addEventListener("submit", function(e) {
      e.preventDefault();
      if (contenedorRespuesta) contenedorRespuesta.innerHTML = "";

      if (!archivo.files || archivo.files.length === 0) {
        marcarCampoFaltante(archivo, "Favor de seleccionar el archivo de texto (.txt) a subir.", "danger", formArch);
        return;
      }

      const fileObj = archivo.files[0];
      if (!/^[a-zA-Z0-9._-]+\.txt$/i.test(fileObj.name)) {
        marcarCampoFaltante(archivo, "El archivo debe tener extensión .txt y su nombre no debe contener espacios, acentos ni caracteres especiales.", "danger", formArch);
        return;
      }

      if (fileObj.size === 0 || fileObj.size > 30000) {
        marcarCampoFaltante(archivo, "El archivo no debe estar vacío ni exceder los 30,000 bytes.", "danger", formArch);
        return;
      }

      if (!["1", "2"].includes(dbArch.value)) {
        marcarCampoFaltante(dbArch, "Favor de seleccionar el Tipo de archivo (Certificados o Títulos).", "danger", formArch);
        return;
      }

      const opcionVal = opcionArch.value;
      if (!["a", "b", "c"].includes(opcionVal)) {
        marcarCampoFaltante(opcionArch, "Favor de seleccionar el Contenido del archivo (opción a, b o c).", "danger", formArch);
        return;
      }

      if (opcionVal === "b" && !["lic", "esp", "mae", "doc"].includes(tipoArch.value)) {
        marcarCampoFaltante(tipoArch, "Para la opción b) es obligatorio seleccionar el Grado académico.", "danger", formArch);
        return;
      }

      enviarFormularioAjax(formArch, document.getElementById("btnSubir"));
    });
  }

  // ---------------------------------------------------------------------------
  // 3. Formulario Histórico
  // ---------------------------------------------------------------------------
  const formHist   = document.getElementById("formatotitulosh");
  const numecoHist = document.getElementById("numeco_hist");
  const dbHist     = document.getElementById("db_hist");
  const btnLimpiarHist = document.getElementById("btnLimpiarHist");

  if (btnLimpiarHist) {
    btnLimpiarHist.addEventListener("click", function() {
      if (contenedorRespuesta) contenedorRespuesta.innerHTML = "";
      limpiarErrores(formHist);
    });
  }

  if (formHist) {
    formHist.addEventListener("submit", function(e) {
      e.preventDefault();
      if (contenedorRespuesta) contenedorRespuesta.innerHTML = "";

      const matVal = numecoHist.value.trim();
      const dbVal  = dbHist.value;

      if (matVal === "") {
        marcarCampoFaltante(numecoHist, "Favor de ingresar la Matrícula para consultar el histórico.", "danger", formHist);
        return;
      }

      if (!/^\d{6,12}$/.test(matVal)) {
        marcarCampoFaltante(numecoHist, "La Matrícula debe contener únicamente entre 6 y 12 dígitos numéricos.", "danger", formHist);
        return;
      }

      if (!["1", "2", "3"].includes(dbVal)) {
        marcarCampoFaltante(dbHist, "Favor de seleccionar el Origen de los datos (Certificados, Títulos o Ambos).", "danger", formHist);
        return;
      }

      enviarFormularioAjax(formHist, document.getElementById("btnEnviarHist"));
    });
  }

  // ---------------------------------------------------------------------------
  // 4. Delegación de evento para el formulario dinámico de Edición
  // ---------------------------------------------------------------------------
  if (contenedorRespuesta) {
    contenedorRespuesta.addEventListener("submit", function(e) {
      const formEd = e.target;
      if (!formEd || formEd.id !== "formEditarCertit") {
        return;
      }
      e.preventDefault();

      const tipoEntregaEl = formEd.querySelector('input[name="tipoentrega"]:checked');
      const tipoEntrega   = tipoEntregaEl ? tipoEntregaEl.value : "";
      const obsEntregaEl  = formEd.querySelector('input[name="obsentrega"]');
      const obsVal        = obsEntregaEl ? obsEntregaEl.value.trim() : "";
      const regexFecha    = /^(0000-00-00|\d{4}-\d{2}-\d{2})$/;
      const camposFecha   = [
        { name: "fenvio",    etiqueta: "Fecha de Envío" },
        { name: "ffirma",    etiqueta: "Fecha de Firma" },
        { name: "frecibido", etiqueta: "Fecha de Recibido" },
        { name: "fentrega",  etiqueta: "Fecha de Entrega" }
      ];

      for (const item of camposFecha) {
        const campo = formEd.querySelector(`input[name="${item.name}"]`);
        const val   = campo ? campo.value.trim() : "";
        if (val !== "" && !regexFecha.test(val)) {
          limpiarErrores(formEd);
          const alertaEd = crearBannerAlerta(`El formato de "${item.etiqueta}" debe ser aaaa-mm-dd (o 0000-00-00).`, "danger");
          alertaEd.classList.add("js-alerta-inline", "mb-3");
          formEd.insertBefore(alertaEd, formEd.firstChild);
          campo.classList.add("is-invalid");
          campo.style.borderColor = "#dc3545";
          campo.style.boxShadow = "0 0 0 0.25rem rgba(220, 53, 69, 0.25)";
          campo.focus();
          campo.select();
          return;
        }
      }

      if (tipoEntrega === "extemporanea" && obsVal === "") {
        limpiarErrores(formEd);
        const alertaEd = crearBannerAlerta("Por favor, escriba la OBSERVACIÓN para la entrega EXTEMPORÁNEA.", "danger");
        alertaEd.classList.add("js-alerta-inline", "mb-3");
        formEd.insertBefore(alertaEd, formEd.firstChild);
        if (obsEntregaEl) {
          obsEntregaEl.classList.add("is-invalid");
          obsEntregaEl.style.borderColor = "#dc3545";
          obsEntregaEl.style.boxShadow = "0 0 0 0.25rem rgba(220, 53, 69, 0.25)";
          obsEntregaEl.focus();
        }
        return;
      }

      enviarFormularioAjax(formEd, formEd.querySelector('button[type="submit"]'));
    });
  }
});
</script>
</body>
</html>