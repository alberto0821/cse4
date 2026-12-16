<?php
declare(strict_types=1);

// 1. Cargar librería ANTES de iniciar sesión para usar el mismo nombre de cookie (__Host-CSESESSID / CSESESSID)
require_once __DIR__ . "/../conex/lib.php";

iniciar_sesion_segura();
$cspNonce = obtener_csp_nonce();
enviar_cabeceras_seguridad($cspNonce);

$esc = static fn(string $texto): string => htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

// 2. Exigir petición POST y origen válido
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || !verificar_origen_peticion()) {
    redirigir_error_cse(1, 13, 1, '../admin/index.php');
}

// 3. Validar token CSRF usando la función centralizada con hash_equals()
$csrfPost = is_string($_POST['csrf_token'] ?? null) ? $_POST['csrf_token'] : null;
if (!verificar_csrf_token($csrfPost)) {
    redirigir_error_cse(1, 13, 1, '../admin/index.php');
}

// 4. Control básico de fuerza bruta por sesión (máximo 5 intentos cada 5 minutos)
$intentos     = (int)($_SESSION['login_intentos'] ?? 0);
$bloqueoHasta = (int)($_SESSION['login_bloqueo_hasta'] ?? 0);

if ($bloqueoHasta > time()) {
    redirigir_error_cse(1, 13, 1, '../admin/index.php');
}

$cve_eco = trim((string)($_POST['numeco'] ?? ''));
$cve_con = (string)($_POST['contra'] ?? '');

if ($cve_con === '' || strlen($cve_con) > 128 || preg_match('/\s/', $cve_con) || !preg_match('/^\d{1,10}$/', $cve_eco)) {
    redirigir_error_cse(1, 12, 1, '../admin/index.php');
}

$bandentrada = false;
$anotacion   = "";

// validar_login() regenera el ID de sesión y renueva $_SESSION['csrf_token'] al autenticar
if (validar_login(1, $cve_eco, $cve_con)) {
    if (revusucse(1, $cve_eco)) {
        unset($_SESSION['login_intentos'], $_SESSION['login_bloqueo_hasta']);

        $_SESSION['Usuario']   = "sesion iniciada";
        $_SESSION['Economico'] = $cve_eco;
        $_SESSION['IP']        = $_SERVER['REMOTE_ADDR'] ?? '';
        $_SESSION['UA']        = hash('sha256', (string)($_SERVER['HTTP_USER_AGENT'] ?? ''));
        $bandentrada = true;
    } else {
        $anotacion = "Usuario sin permisos activos en CSE, favor de avisar a la Coordinación.";
    }
} else {
    $intentos++;
    $_SESSION['login_intentos'] = $intentos;
    if ($intentos >= 5) {
        $_SESSION['login_bloqueo_hasta'] = time() + 300;
    }
    $anotacion = "Número económico o contraseña no válidos, favor de verificar.";
}

if (!$bandentrada) {
    $tokenActual = (string)($_SESSION['csrf_token'] ?? '');
    echo pcse(1, 0, $tokenActual, [], $cspNonce);
    ?>
<div class="contenido-int">
  <div class="col-md-12 text-center">
    <h2 class="subtitulo-rojo">Aviso</h2>
  </div>
  <div class="row g-3 tab-content text-center my-4">
    <div class="h4">
      <strong><?= $esc($anotacion); ?></strong>
    </div>
    <div class="mt-4">
      <form action="../conex/salir.php" method="POST" id="regresar">
        <input type="hidden" name="csrf_token" value="<?= $esc($tokenActual); ?>">
        <button type="submit" class="btn btn-primary btn-lg" value="regresar" name="accion">
          <i class="bi bi-arrow-left-square"></i>&nbsp;Regresar
        </button>
      </form>
    </div>
  </div>
</div>
<?php
    echo fcse(1, 0);
    exit();
}

// Recuperar menú validado mediante la función centralizada
$sesionInfo     = verificar_sesion_cse(1, [], true);
$menuAgrupado   = $sesionInfo['menu'];
$nombreCompleto = $esc((string)($_SESSION['Nomcom'] ?? ''));

echo pcse(1, 1, (string)$_SESSION['csrf_token'], $menuAgrupado, $cspNonce);
?>

        <div class="contenido-int">
          <div class="col-md-12 text-center">
            <h2 class="subtitulo-rojo">Bienvenid@:</h2>
          </div>
          <div class="tab-content my-4">
            <div class="row justify-content-md-center mb-3">
              <div class="col-md-auto">
                <strong><?= $nombreCompleto; ?></strong>
              </div>
            </div>
            <div class="row justify-content-md-center mb-3">
              <div class="col-md-auto">Sistema para la Coordinaci&oacute;n de Sistemas Escolares</div>
            </div>
            <div class="row justify-content-md-center">
              <div class="col-md-auto">Selecciona una de las opciones del men&uacute; superior</div>
            </div>
          </div>
        </div>
<?php echo fcse(1, 0); ?>