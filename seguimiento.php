<?php
declare(strict_types=1);

require_once __DIR__ . "/conex/lib.php";

iniciar_sesion_segura();
$cspNonce = obtener_csp_nonce();
enviar_cabeceras_seguridad($cspNonce);

if (!in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true)) {
    http_response_code(405);
    header('Allow: GET, HEAD');
    exit;
}

$csrfTokenRaw    = (string)($_SESSION['csrf_token'] ?? '');
$csrfTokenSeguro = htmlspecialchars($csrfTokenRaw, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$nonceSeguro     = htmlspecialchars($cspNonce, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

echo pcse(0, 0, $csrfTokenRaw, [], $cspNonce);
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
      <h4 class="pb-4 mb-4 subtitulo-rojo"> Seguimiento del Certificado Total, T&iacute;tulo o Grado Acad&eacute;mico </h4>
      <div>&nbsp;</div>
      <!------------------------------->
      <!-- Formulario -->
      <form name="seguimiento" method="POST" id="seguimiento" autocomplete="off" novalidate>
        <input type="hidden" name="csrf_token" id="csrf_token" value="<?= $csrfTokenSeguro ?>">
        <div class="row mb-4 text-center">
          <label for="matricula" class="sm:col-3 col-form-label">Matr&iacute;cula:</label>
          <div class="sm:col-9">
            <input 
              type="text" 
              inputmode="numeric" 
              pattern="[0-9]{7,10}" 
              minlength="7"
              maxlength="10" 
              class="form-control" 
              id="matricula" 
              name="matricula" 
              placeholder="Ingresa tu matrícula (7 a 10 dígitos)"
              autocomplete="off"
              required
            >
          </div>
        </div>
        <div>&nbsp;</div>
        <div class="text-center mt-4">
          <button id="btnRevisar" class="w-50 btn-solid theme-primary btn-lg" type="submit">
            Revisar
          </button>
        </div>
      </form>
      <div>&nbsp;</div>
      <hr class="my-4">
      <div>&nbsp;</div>	
      <!------------------------------->
      <div id="seguimiento_inf" aria-live="polite"></div>
      <!-------------------------------> 
    </div>
  </div>
</div>
<?php
echo fcse(0, 1);
?>
<script nonce="<?= $nonceSeguro ?>">
$(function() {
  const $form = $("#seguimiento");
  const $inputMatricula = $("#matricula");
  const $btnRevisar = $("#btnRevisar");
  const $resultado = $("#seguimiento_inf");
  let peticionEnCurso = null;

  // Sanitización preventiva en tiempo real: elimina caracteres no numéricos al escribir o pegar
  $inputMatricula.on("input", function() {
    const limpio = this.value.replace(/\D+/g, "").slice(0, 10);
    if (this.value !== limpio) {
      this.value = limpio;
    }
  });

  $form.on("submit", function(e) {
    e.preventDefault();

    const matriculav = $inputMatricula.val().trim();
    const csrfToken = $('meta[name="csrf-token"]').attr("content") || $("#csrf_token").val();

    // Regla unificada con backend: únicamente entre 7 y 10 dígitos numéricos
    if (!/^\d{7,10}$/.test(matriculav)) {
      $resultado.html('<p class="error text-center">Favor de ingresar una matrícula válida (solo números, de 7 a 10 dígitos).</p>');
      $inputMatricula.trigger("focus");
      return;
    }

    if (peticionEnCurso && peticionEnCurso.readyState !== 4) {
      peticionEnCurso.abort();
    }

    peticionEnCurso = $.ajax({
      url: "seguimiento_inf.php",
      type: "POST",
      dataType: "html",
      timeout: 15000,
      headers: {
        "X-CSRF-Token": csrfToken,
        "X-Requested-With": "XMLHttpRequest"
      },
      data: { 
        matricula: matriculav,
        csrf_token: csrfToken
      },
      beforeSend: function() {
        $btnRevisar.prop("disabled", true).text("Consultando...");
        $resultado.html('<p class="text-center">Buscando información...</p>');
      },
      success: function(response) {
        $resultado.html(response);
      },
      error: function(xhr, status) {
        if (status === "abort") {
          return;
        }
        if (xhr.status === 403) {
          $resultado.html('<p class="error text-center">Tu sesión de seguridad expiró por inactividad. Por favor recarga la página e intenta de nuevo.</p>');
        } else if (xhr.responseText && xhr.status >= 400 && xhr.status < 500) {
          $resultado.html(xhr.responseText);
        } else {
          $resultado.html('<p class="error text-center">Ocurrió un error al cargar la información. Intenta nuevamente.</p>');
        }
      },
      complete: function() {
        $btnRevisar.prop("disabled", false).text("Revisar");
        peticionEnCurso = null;
      }
    });
  });
});
</script>
</body>
</html>