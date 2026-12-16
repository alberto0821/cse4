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
            <li class="breadcrumb-item" aria-current="page"> <a class="breadcrumb-link active" href="#">Cambio de turno</a> </li>
          </ol>
        </nav>
      </div>
      <!----------------->
      <div>&nbsp;</div>
      <hr class="my-4">
      <div>&nbsp;</div>
      <!----------------->
      <h3 class="pb-4 mb-4 subtitulo-rojo">Cambio del turno matutino al vespertino y viceversa.</h3>
      <article class="blog-post">
        <div class="col-12 texto-rojo" align="center">
          <h4><strong>Requisitos</strong></h4>
        </div>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">
          <ul>
            <li>Ser alumna o alumno de la UAM Unidad Azcapotzalco, perteneciente a la Divisi&oacute;n de Ciencias y Artes para el Diseño (CAD).</li>
            <div>&nbsp;</div>
            <li>Realizar el tr&aacute;mite de manera personal.</li>
          </ul>
        </div>
        <!------------------->
        <div>&nbsp;</div>
        <hr class="my-4">
        <div>&nbsp;</div>
        <!------------------->
        <div class="col-12 texto-rojo" align="center">
          <h4><strong>Procedimiento</strong></h4>
        </div>
        <div>&nbsp;</div>
        <i class="bi bi-1-circle fg-primary" style="font-size: 2rem;"></i>&emsp;Enviar un correo electr&oacute;nico para consultar c&oacute;mo realizar la solicitud y conocer la documentaci&oacute;n necesaria.
        <div>&nbsp;</div>
        <div class="text-balance ms-12"> <a class="w-25 btn-solid theme-primary btn-lg" role="button" href="mailto:sacad@azc.uam.mx" target="_blank" rel="noopener noreferrer">sacad@azc.uam.mx</a> </div>
        <div>&nbsp;</div>
        <i class="bi bi-2-circle fg-primary" style="font-size: 2rem;"></i>&emsp;Enviar la solicitud junto con toda la documentaci&oacute;n requerida por la Divisi&oacute;n de CAD.
        <div>&nbsp;</div>
        <i class="bi bi-3-circle fg-primary" style="font-size: 2rem;"></i>&emsp;Si el cambio es autorizado, verificar en el M&oacute;dulo de Informaci&oacute;n Escolar (apartado de Informaci&oacute;n Acad&eacute;mica) que el cambio de turno se haya efectuado. El nuevo turno aplicar&aacute; a partir del siguiente trimestre lectivo. 
        <!------------------->
        <div>&nbsp;</div>
        <hr class="my-4">
        <div>&nbsp;</div>
        <!------------------->
        <div class="col-12 texto-rojo" align="center">
          <h4><strong>Consideraciones importantes para otras divisiones</strong></h4>
        </div>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">
          <ul>
            <li><strong>Ciencias B&aacute;sicas e Ingenier&iacute;a (CBI):</strong> El turno es &uacute;nico. El alumnado puede inscribir Unidades de Enseñanza-Aprendizaje (UEA) en el turno matutino, vespertino o en horario mixto sin necesidad de solicitar cambio de turno.</li>
            <div>&nbsp;</div>
            <li><strong>Ciencias Sociales y Humanidades (CSH):</strong> La mayor&iacute;a de las UEA se imparten en el turno matutino. &uacute;nicamente en las licenciaturas en Administraci&oacute;n y en Derecho se programan algunas UEA de trimestres avanzados en el turno vespertino; sin embargo, no existe restricci&oacute;n de turno, por lo que tampoco es necesario solicitar este tr&aacute;mite para inscribirlas.</li>
          </ul>
        </div>
        <!------------------->
        <div>&nbsp;</div>
        <hr class="my-4">
        <div>&nbsp;</div>
        <!------------------->
        <div class="col-12 texto-rojo" align="center">
          <h4><strong>Contactos</strong></h4>
        </div>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">
          <ul>
            <li><strong>Ciencias y Artes para el Dise&ntilde;o: </strong>
              <div>&nbsp;</div>
              <div class="text-balance ms-12"> <strong>Lic. Mar&iacute;a de los &Aacute;ngeles Z&uacute;&ntilde;iga Gonzalez</strong><br>
                Correo electr&oacute;nico: <a href="mailto:mazg@azc.uam.mx" style="color: crimson;" target="_blank" rel="noopener noreferrer">mazg@azc.uam.mx</a> <br>
                Tel&eacute;fono: <a href="tel:(52) 55-5318-9147" style="color: crimson;">55-5318-9147</a><br>
                Edificio: H, planta baja. </div>
            </li>
            <div>&nbsp;</div>
            <li><strong>Coordinaci&oacute;n de Sistemas Escolares: </strong>
              <div>&nbsp;</div>
              <div class="text-balance ms-12"> <strong>Secci&oacute;n de An&aacute;lisis y Programaci&oacute;n Escolar</strong><br>
                Correo electr&oacute;nico: <a href="mailto:secpro@azc.uam.mx" style="color: crimson;" target="_blank" rel="noopener noreferrer">secpro@azc.uam.mx</a> <br>
                Tel&eacute;fono: <a href="tel:(52) 55-5318-9294" style="color: crimson;">55-5318-9294</a><br>
                Edificio: T, planta baja. </div>
            </li>
          </ul>
        </div>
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
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="./guias/cambio_turno.pdf" target="_blank" rel="noopener noreferrer">Cambio de turno</a>
          <div>&nbsp;</div>
          <hr class="my-4">
          <div class="col-12 texto-rojo">Contactos</div>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="mailto:sacad@azc.uam.mx" target="_blank" rel="noopener noreferrer">CAD</a>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="mailto:secpro@azc.uam.mx" target="_blank" rel="noopener noreferrer">CSE</a>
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
echo fcse(0, 0);
?>