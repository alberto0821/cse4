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
            <li class="breadcrumb-item"> <a class="breadcrumb-link" href="#">Egre</a> </li>
            <li class="breadcrumb-divider">›</li>
            <li class="breadcrumb-item" aria-current="page"> <a class="breadcrumb-link active" href="tramites_egre.php">Tr&aacute;mites</a> </li>
          </ol>
        </nav>
      </div>
      <!----------------->
      <article class="blog-post"> 
        <!----------------->
        <div>&nbsp;</div>
        <hr class="my-4">
        <div>&nbsp;</div>
        <!----------------->
        <h3 class="pb-4 mb-4 subtitulo-rojo"> Tr&aacute;mites de Egresados </h3>
        <!------------------------------->
        <div>&nbsp;</div>
        <!-------------------------------> 
        <!-------------------------------> 
        <i class="bi bi-circle-fill fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Expedici&oacute;n de Documentos Oficiales</strong>
        <div class="md:d-flex justify-content-evenly align-items-center  mt-4" align="center"> 
          <!---------------->
          <div class="w-100 p-4 m-3"><a class="w-100 btn-solid theme-primary btn-lg" role="button" href="./credencial_egre.php" target="_self">Credencial de egresado</a></div>
          <!---------------->
          <div class="w-100 p-4 m-3"><a class="w-100 btn-solid theme-primary btn-lg" role="button" href="./constancias_egre.php" target="_self">Constancias de Estudios</a></div>
        </div>
        <!------------------------------->
        <div class="lg:d-flex justify-content-evenly align-items-center  mt-4" align="center">
          <div class="w-100 p-4 m-3"><a class="w-100 btn-solid theme-primary btn-lg" role="button" href="./certificado_total.php" target="_self">Certificado Total de Estudios</a></div>
          <div class="w-100 p-4 m-3"><a class="w-100 btn-solid theme-primary btn-lg" role="button" href="https://dse.uam.mx/cedula-profesional-electronica/" target="_self">Cedula profesional electr&oacute;nica</a></div>
        </div>
        <div class="lg:d-flex justify-content-evenly align-items-center  mt-4" align="center">
          <div class="btn-group btn-group-divider w-100 p-4 m-3" role="group" aria-label="Solid example"> <a class="w-100 btn-subtle theme-primary btn-lg" role="button" href="https://www.facebook.com/share/v/1F2DaxrU2P/" target="_blank" rel="noopener noreferrer">Video</a> <a class="w-100 btn-solid theme-primary btn-lg" role="button" href="./guias/guia_titulo_lic.pdf" target="_blank" rel="noopener noreferrer">Gu&iacute;a: Titulo Profesional (Licenciatura)</a> </div>
          <div class="btn-group btn-group-divider w-100 p-4 m-3" role="group" aria-label="Solid example"> <a class="w-100 btn-subtle theme-primary btn-lg" role="button" href="https://www.facebook.com/share/v/1F2DaxrU2P/" target="_blank" rel="noopener noreferrer">Video</a> <a class="w-100 btn-solid theme-primary btn-lg" role="button" href="./guias/guia_grado_acad.pdf" target="_blank" rel="noopener noreferrer">Gu&iacute;a: Grado Academico (Posgrado)</a> </div>
        </div>
        <!-------------------------------> 
        <!-------------------------------> 
        <!-------------------------------> 
        <!------------------------------->
        <div>&nbsp;</div>
        <i class="bi bi-circle-fill fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Tr&aacute;mites Especiales</strong>
        <div class="md:d-flex justify-content-evenly align-items-center mb-4" align="center">
          <div class="w-100 p-4 m-3"><a class="w-100 btn-solid theme-primary btn-lg" role="button" href="#" target="_self">Ayuda impresion tesis (Trabajadores UAM)</a></div>
          <div class="w-100 p-4 m-3"><a class="w-100 btn-solid theme-primary btn-lg" role="button" href="./imss_baja_lic.php" target="_self">Baja del Seguro para el Alumnado (IMSS)</a></div>
        </div>
        <div class="md:d-flex justify-content-evenly align-items-center mb-4" align="center">
          <div class="w-100 p-4 m-3"><a class="w-100 btn-solid theme-primary btn-lg" role="button" href="./segunda_lic.php" target="_self">Segunda licenciatura</a></div>
          <div class="w-100 p-4 m-3"><a class="w-100 btn-solid theme-primary btn-lg" role="button" href="https://www.uam.mx/posgrados/maestrias.html" target="_self">Posgrados UAM</a></div>
        </div>
		<div class="md:d-flex justify-content-evenly align-items-center mb-4" align="center">
          <div class="w-100 p-4 m-3"><a class="w-100 btn-solid theme-primary btn-lg" role="button" href="./seguimiento.php" target="_self">Seguimiento certificado, titulo o grado</a></div>
        </div>  
        <!-------------------------------> 
        <!------------------------------->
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
          <div class="col-12 texto-rojo">Coordinaciones de Servicios Escolares</div>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-danger btn-lg" style="background-color: #CD032E; border-color: #CD032E;" role="button" href="https://cse.azc.uam.mx/" target="_blank" rel="noopener noreferrer">Azcapotzalco</a>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-success btn-lg" style="background-color: #57A519; border-color:  #57A519;" role="button" href="https://cse.izt.uam.mx/" target="_blank" rel="noopener noreferrer">Iztapalapa</a>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" style="background-color: #0072CE; border-color:  #0072CE;" role="button" href="https://escolares.xoc.uam.mx/" target="_blank" rel="noopener noreferrer">Xochimilco</a>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-danger btn-lg" style="background-color: #F08200; border-color: #F08200;" role="button" href="https://www.cua.uam.mx/servicios/sistemas-escolares" target="_blank" rel="noopener noreferrer">Cuajimalpa</a>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-accent btn-lg" style="background-color: #AD25A8; border-color: #AD25A8;" role="button" href="https://www.ler.uam.mx/UAML_Comunidad/cse/" target="_blank" rel="noopener noreferrer">Lerma</a>
          <div>&nbsp;</div>
          <hr class="my-4">
          <div>&nbsp;</div>
          <div class="col-12 texto-rojo">Direcci&oacute;n de Sistemas Escolares</div>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-inverse btn-lg" style="background-color: #000; border-color: #000;" role="button" href="https://dse.uam.mx/" target="_blank" rel="noopener noreferrer">DSE</a> </div>
      </div>
    </div>
  </div>
</div>
<!----------------------> 
<!---------------------->
<?php
echo fcse( 0, 0 );
?>