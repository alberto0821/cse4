<?php
declare(strict_types=1);

require_once __DIR__ . "/conex/lib.php";

// Iniciar sesión segura, generar nonce CSP y enviar cabeceras de seguridad antes de cualquier salida
iniciar_sesion_segura();
$cspNonceRaw = obtener_csp_nonce();
enviar_cabeceras_seguridad($cspNonceRaw);

if (!in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true)) {
    http_response_code(405);
    header('Allow: GET, HEAD');
    exit;
}

$csrfTokenRaw = (string)($_SESSION['csrf_token'] ?? '');
echo pcse(0, 0, $csrfTokenRaw, [], $cspNonceRaw);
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
            <li class="breadcrumb-item" aria-current="page"> <a class="breadcrumb-link active" href="#">Actualizaci&oacute;n de datos personales</a> </li>
          </ol>
        </nav>
      </div>
      <!----------------->
      <div>&nbsp;</div>
      <hr class="my-4">
      <div>&nbsp;</div>
      <!----------------->
      <h3 class="pb-4 mb-4 subtitulo-rojo"> Actualizaci&oacute;n de Datos Personales </h3>
      <article class="blog-post"> 
        <!------------------------------->
        <div class="col-12 texto-rojo" align="center">
          <h4><strong>Requisitos</strong></h4>
        </div>
        <div>&nbsp;</div>
        <i class="bi bi-1-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Condici&oacute;n acad&eacute;mica:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12"> Ser alumna(o) activa(o) de la UAM Unidad Azcapotzalco. </div>
        <div>&nbsp;</div>
        <i class="bi bi-2-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Car&aacute;cter personal:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12"> El tr&aacute;mite debe ser realizado &uacute;nicamente por el interesado. </div>
        <div>&nbsp;</div>
        <i class="bi bi-3-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Identificaci&oacute;n:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12"> Presentar credencial actualizada de alumna(o) o una identificaci&oacute;n oficial vigente con fotograf&iacute;a y firma. </div>
        <div>&nbsp;</div>
        <i class="bi bi-4-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Comprobante del cambio:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12"> Documento oficial escaneado que respalde la modificaci&oacute;n solicitada (por ejemplo, acta de nacimiento para corregir errores en el nombre o comprobante de domicilio para actualizar la direcci&oacute;n). </div>
        <div>&nbsp;</div>
        <hr class="my-4">
        <div>&nbsp;</div>
        <div class="col-12 texto-rojo" align="center">
          <h4><strong>Procedimiento</strong></h4>
        </div>
        <div>&nbsp;</div>
        <i class="bi bi-1-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Env&iacute;o de informaci&oacute;n:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12"> A partir del lunes de la 1.ª semana y hasta el &uacute;ltimo d&iacute;a h&aacute;bil indicado para generar la l&iacute;nea de captura, env&iacute;a desde tu correo electr&oacute;nico institucional el documento oficial escaneado que avale el cambio, al siguiente correo:
          <div>&nbsp;</div>
          <div><a class="w-25 btn-solid theme-primary btn-lg" role="button" href="mailto:secpro@azc.uam.mx" target="_blank" rel="noopener noreferrer">secpro@azc.uam.mx</a></div>
        </div>
        <div>&nbsp;</div>
        <i class="bi bi-2-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Verificaci&oacute;n en sistema:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12"> Ingresa al M&oacute;dulo de Informaci&oacute;n Escolar, selecciona la opci&oacute;n "Datos personales" y confirma que la actualizaci&oacute;n se haya registrado correctamente. </div>
        <div>&nbsp;</div>
        <i class="bi bi-3-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Aclaraciones:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12"> Si el cambio no se refleja, acude a la brevedad a las oficinas de la Secci&oacute;n de An&aacute;lisis y Programaci&oacute;n Escolar con tu documento oficial para solicitar la correcci&oacute;n.
          <div>&nbsp;</div>
          <div>&nbsp;</div>
          <i class="bi bi-circle-fill fg-danger" style="font-size: 1rem;"></i>&emsp;<strong>Aviso Importante:</strong> Se sugiere realizar el procedimiento con suficiente anticipaci&oacute;n. Una vez concluido el periodo establecido, <strong>NO se recibir&aacute;n solicitudes extempor&aacute;neas.</strong> </div>
        <!-------------------------------> 
      </article>
      <div>&nbsp;</div>
      <hr class="my-4">
    </div>
    <!-----------------------------> 
    <!----fin----Interes-----------> 
    <!-----------------------------> 
    <!-----------------------------> 
    <!--------Divisiones-----------> 
    <!----------------------------->
    <div class="md:col-3">
      <div class="position-sticky" style="top: 2rem;">
        <div align="center">
          <div class="col-12 texto-rojo">Gu&iacute;a</div>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="./guias/datos_personales.pdf" target="_blank" rel="noopener noreferrer">Gu&iacute;a</a>
          <div>&nbsp;</div>
          <hr class="my-4">
        </div>
      </div>
    </div>
  </div>
</div>
<!----------------------> 
<!---------------------->
<?php
echo fcse( 0, 0 );
?>