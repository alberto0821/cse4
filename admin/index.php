<?php
declare(strict_types=1);

require_once __DIR__ . "/../conex/lib.php";

// Iniciar sesión segura, generar nonce CSP y enviar cabeceras de seguridad
iniciar_sesion_segura();
$cspNonce = obtener_csp_nonce();
enviar_cabeceras_seguridad($cspNonce);

if (!in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true)) {
    http_response_code(405);
    header('Allow: GET, HEAD');
    exit;
}

$esc             = static fn(string $texto): string => htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$csrfTokenRaw    = (string)($_SESSION['csrf_token'] ?? '');
$csrfTokenSeguro = $esc($csrfTokenRaw);
$nonceSeguro     = $esc($cspNonce);

echo pcse(1, 0, $csrfTokenRaw, [], $cspNonce);
?>
<div class="contenido-int">
  <div class="col-md-12" align="center">
    <h2 class="texto-rojo">Administraci&oacute;n CSE</h2>
  </div>
  <!----->
  <div>&nbsp;</div>
  <!-- method="POST" evita exponer credenciales en la URL -->
  <form id="formLogin" action="bienvenida.php" method="POST" novalidate>
    <!-- Token de seguridad contra ataques CSRF -->
    <input type="hidden" name="csrf_token" value="<?= $csrfTokenSeguro ?>">
    <div class="form-field">
      <label for="numeco" class="form-label">Número Económico</label>
      <input
        type="text"
        inputmode="numeric"
        pattern="[0-9]+"
        maxlength="10"
        class="form-control"
        id="numeco"
        name="numeco"
        placeholder="Solo n&uacute;meros, sin espacios"
        autocomplete="username"
        required
      >
      <div class="form-text"> Por favor, ingresa un Número Económico (solo dígitos). </div>
    </div>
    <div>&nbsp;</div>
    <div class="form-field">
      <label for="contra" class="form-label">Contrase&ntilde;a</label>
      <input
        type="password"
        maxlength="128"
        class="form-control"
        id="contra"
        name="contra"
        placeholder="Ingresa tu contrase&ntilde;a"
        autocomplete="current-password"
        required
      >
      <div class="form-text"> Por favor, ingresa una contrase&ntilde;a (sin espacios). </div>
    </div>
    <div>&nbsp;</div>
    <div class="row" align="center">
      <div class="sm:col-6 p-3 mx-auto">
        <button type="submit" class="w-50 btn-solid theme-success"><i class="bi bi-arrow-right-square"></i>&nbsp;Ingresar</button>
      </div>
      <div class="sm:col-6 p-3 mx-auto">
        <button type="reset" id="btnLimpiar" class="w-50 btn-solid theme-primary"><i class="bi bi-eraser"></i>&nbsp;Limpiar</button>
      </div>
    </div>
    <div>&nbsp;</div>
    <div class="row" align="center">
      <div class="sm:col-3 p-3">&nbsp;</div>
      <div class="sm:col-6 p-3"> <a class="w-50 btn-solid theme-primary" data-bs-toggle="collapse" href="#collapseExample" role="button" aria-expanded="false" aria-controls="collapseExample"> ¿Olvidaste la contrase&ntilde;a<br>
        o no cuentas con tu CAR? </a>
        <div>&nbsp;</div>
        <div class="collapse" id="collapseExample">
          <div class="card card-body"> Si olvidaste tu Clave de Acceso a la Red (CAR) o a&uacute;n no la has tramitado, puedes solicitarla en la Secci&oacute;n de Soporte T&eacute;cnico y Redes (edificio T, planta baja) presentando tu credencial vigente, de lunes a viernes de 07:00 a 22:00 horas. Tambi&eacute;n puedes consultar la siguiente informaci&oacute;n sobre la CAR:<br>
            <br>
            <a target="_blank" rel="noopener noreferrer" class="theme-danger" href="https://csc.azc.uam.mx/info/faq_red.pdf">preguntas frecuentes</a> </div>
        </div>
      </div>
      <div class="sm:col-3 p-3">&nbsp;</div>
    </div>
  </form>
</div>
<!----------------------> 
<!---------------------->
<?php
echo fcse(1, 1);
?>
<script nonce="<?= $nonceSeguro ?>">
document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('formLogin');
  const numecoInput = document.getElementById('numeco');
  const contraInput = document.getElementById('contra');
  const btnLimpiar = document.getElementById('btnLimpiar');

  // Filtrar en tiempo real para que solo acepte dígitos
  numecoInput.addEventListener('input', () => {
    numecoInput.value = numecoInput.value.replace(/\D/g, '').slice(0, 10);
  });

  form.addEventListener('submit', (event) => {
    let esValido = true;
    const numecoVal = numecoInput.value.trim();
    const contraVal = contraInput.value;

    // Validar que Número Económico contenga exclusivamente dígitos (1 a 10)
    if (!/^\d{1,10}$/.test(numecoVal)) {
      numecoInput.classList.add('is-invalid');
      if (esValido) numecoInput.focus();
      esValido = false;
    } else {
      numecoInput.classList.remove('is-invalid');
    }

    // Validar que la contraseña no esté vacía ni contenga espacios
    if (contraVal === '' || /\s/.test(contraVal)) {
      contraInput.classList.add('is-invalid');
      if (esValido) contraInput.focus();
      esValido = false;
    } else {
      contraInput.classList.remove('is-invalid');
    }

    if (!esValido) {
      event.preventDefault();
    }
  });

  if (btnLimpiar) {
    btnLimpiar.addEventListener('click', () => {
      numecoInput.classList.remove('is-invalid');
      contraInput.classList.remove('is-invalid');
    });
  }
});
</script>
</body></html>