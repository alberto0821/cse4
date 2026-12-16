<?php
declare(strict_types=1);

// 1. Cargar librería ANTES de iniciar sesión para usar el mismo nombre de cookie (__Host-CSESESSID / CSESESSID)
require_once __DIR__ . "/../conex/lib.php";

iniciar_sesion_segura();
$cspNonce = obtener_csp_nonce();
enviar_cabeceras_seguridad($cspNonce);

if (!in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true)) {
    http_response_code(405);
    header('Allow: GET, HEAD');
    exit();
}

// 2. Verificar sesión autenticada, consistencia de huella y permisos de menú
$paginaActual = basename((string)($_SERVER['SCRIPT_NAME'] ?? 'impni.php'));
$sesionInfo   = verificar_sesion_cse(1, [$paginaActual, 'impni.php'], true);
$menuAgrupado = $sesionInfo['menu'];

$esc             = static fn(string $texto): string => htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$csrfTokenRaw    = (string)($_SESSION['csrf_token'] ?? '');
$csrfTokenSeguro = $esc($csrfTokenRaw);
$nonceSeguro     = $esc($cspNonce);

echo pcse(1, 1, $csrfTokenRaw, $menuAgrupado, $cspNonce);
?>
<!-------------------------------------------------------------------------------------->
<div class="contenido-int">
 <h4 class="pb-4 mb-4 subtitulo-rojo"> Impresi&oacute;n Nuevo Ingreso Licenciatura y Posgrado </h4>
      <div>&nbsp;</div>
          <div id="impni_inf" aria-live="polite"></div>
          <div>&nbsp;</div>
			<!---------->
			 <!-- Formulario -->
			<!---------->
			
          <form class="row g-3" action="impni_rev.php" name="ingreso" method="POST" id="ingreso" novalidate>
            <input type="hidden" name="csrf_token" value="<?= $csrfTokenSeguro ?>">
            <div class="row mb-4 text-center">
          <label for="matricula" class="sm:col-3 col-form-label">Matr&iacute;cula:</label>
          <div class="sm:col-9">
            <input 
              type="text" 
              inputmode="numeric" 
              pattern="[0-9]{6,12}" 
              minlength="6"
              maxlength="12" 
              class="form-control" 
              id="matricula" 
              name="matricula" 
              placeholder="Ingresa la matrícula (6 a 12 dígitos)"
              autocomplete="off"
              required
            >
          </div>
        </div>
            <div>&nbsp;</div>
            <!-- <div class="row justify-content-md-center"> -->
          <!-- <div align="center"> -->
    <div class="row" align="center">
      <div class="sm:col-6 p-3 mx-auto">
		  <button id="btnRevisar" class="w-50 btn-solid theme-success" type="submit">
            <i class="bi bi-arrow-right-square"></i>&nbsp;Revisar
          </button>
        
      </div>
      <div class="sm:col-6 p-3 mx-auto">
        <button type="reset" id="btnLimpiar" class="w-50 btn-solid theme-primary"><i class="bi bi-eraser"></i>&nbsp;Limpiar</button>
      </div>
      
    </div>
			  
       
     <!--   </div>  -->
          </form>
          <div>&nbsp;</div>
        </div>
<?php
echo fcse(1, 1);
?>
<!---------------------------------------------------------------------------------------------------------------------------->
<script nonce="<?= $nonceSeguro ?>">
document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("ingreso");
  const inputMat = document.getElementById("matricula");
  const contenedorRespuesta = document.getElementById("impni_inf");
  const btnLimpiar = document.getElementById("btnLimpiar");
  const btnRevisar = document.getElementById("btnRevisar");
  const textoBtnOriginal = btnRevisar ? btnRevisar.innerHTML : "";

  function mostrarAlerta(mensaje, tipo = "danger") {
    if (!contenedorRespuesta) return;
    contenedorRespuesta.innerHTML = "";
    const div = document.createElement("div");
    div.className = `alert alert-${tipo} text-center`;
    div.setAttribute("role", "alert");
    const strong = document.createElement("strong");
    strong.textContent = mensaje;
    div.appendChild(strong);
    contenedorRespuesta.appendChild(div);
  }

  function limpiarEstado() {
    if (contenedorRespuesta) contenedorRespuesta.innerHTML = "";
    if (inputMat) {
      inputMat.classList.remove("is-invalid");
      inputMat.removeAttribute("aria-invalid");
      inputMat.style.borderColor = "";
      inputMat.style.boxShadow = "";
    }
  }

  if (btnLimpiar) {
    btnLimpiar.addEventListener("click", limpiarEstado);
  }

  if (inputMat) {
    inputMat.addEventListener("input", function () {
      inputMat.value = inputMat.value.replace(/\D/g, "").slice(0, 12);
    });
  }

  window.addEventListener("pageshow", function () {
    if (btnRevisar) {
      btnRevisar.disabled = false;
      btnRevisar.innerHTML = textoBtnOriginal;
    }
  });

  if (form && inputMat) {
    form.addEventListener("submit", function (e) {
      limpiarEstado();
      const val = inputMat.value.trim();

      if (val === "") {
        e.preventDefault();
        inputMat.classList.add("is-invalid");
        inputMat.setAttribute("aria-invalid", "true");
        inputMat.style.borderColor = "#dc3545";
        inputMat.style.boxShadow = "0 0 0 0.25rem rgba(220, 53, 69, 0.25)";
        mostrarAlerta("Por favor, escriba la Matrícula.");
        inputMat.focus();
        return;
      }

      if (!/^\d{6,12}$/.test(val)) {
        e.preventDefault();
        inputMat.classList.add("is-invalid");
        inputMat.setAttribute("aria-invalid", "true");
        inputMat.style.borderColor = "#dc3545";
        inputMat.style.boxShadow = "0 0 0 0.25rem rgba(220, 53, 69, 0.25)";
        mostrarAlerta("Por favor, ingrese una Matrícula válida (solo números, de 6 a 12 dígitos).");
        inputMat.focus();
        return;
      }

      inputMat.value = val;
      if (btnRevisar) {
        btnRevisar.disabled = true;
        btnRevisar.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>&nbsp;Buscando...';
      }
    });
  }
});
</script>
<!---------------------------------------------------------------------------------------------------------------------------->
</body>
</html>