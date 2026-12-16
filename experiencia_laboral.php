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
            <li class="breadcrumb-item" aria-current="page"> <a class="breadcrumb-link active" href="#">Experiencia laboral</a> </li>
          </ol>
        </nav>
      </div>
      <!----------------->
      <div>&nbsp;</div>
      <hr class="my-4">
      <div>&nbsp;</div>
      <!----------------->
      <h3 class="pb-4 mb-4 subtitulo-rojo"> Conclusi&oacute;n de cr&eacute;ditos por experiencia laboral </h3>
      <article class="blog-post"> 
        <!------------------------------->
        <div>&nbsp;</div>
        <p>Esta modalidad permite concluir los estudios de licenciatura a quienes hayan perdido la calidad de alumno &uacute;nicamente por el vencimiento del plazo m&aacute;ximo de diez años (o de la pr&oacute;rroga autorizada por el consejo divisional correspondiente).</p>
        <div>&nbsp;</div>
        <p><strong>Nota: </strong>Esta opci&oacute;n no aplica para alumnos de posgrado.</p>
        <!------------------->
        <div>&nbsp;</div>
        <hr class="my-4">
        <div>&nbsp;</div>
        <!------------------->
        <div class="col-12 texto-rojo" align="center">
          <h4><strong>Requisitos</strong></h4>
        </div>
        <div>&nbsp;</div>
        <i class="bi bi-1-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Avance de cr&eacute;ditos:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">Constancia expedida por la Coordinaci&oacute;n de Sistemas Escolares que acredite al menos el 90 % de los cr&eacute;ditos del plan de estudios cursado. </div>
        <div>&nbsp;</div>
        <i class="bi bi-2-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Tiempo transcurrido: </strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">Haber dejado pasar cinco años o m&aacute;s a partir del vencimiento del plazo m&aacute;ximo para concluir los estudios (o de la pr&oacute;rroga autorizada por el consejo divisional). </div>
        <div>&nbsp;</div>
        <i class="bi bi-3-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Experiencia laboral comprobable: </strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">Documentaci&oacute;n oficial que acredite actividades laborales durante al menos los cinco años previos a la fecha de la solicitud. Dichas actividades deben ser equivalentes a los objetivos del plan y los programas de estudio vigentes. </div>
        <div>&nbsp;</div>
        <i class="bi bi-4-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Trayectoria profesional:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">Curr&iacute;culum vitae in extenso.</div>
        <div>&nbsp;</div>
        <i class="bi bi-5-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Solicitud formal:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">Escrito dirigido a la Direcci&oacute;n de la Divisi&oacute;n en el que se expongan los motivos de la petici&oacute;n.</div>
        <div>&nbsp;</div>
        <i class="bi bi-6-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Sin solicitudes previas:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">No haber presentado anteriormente una solicitud similar ante la divisi&oacute;n.</div>
        <!----------------->
        <div>&nbsp;</div>
        <hr class="my-4">
        <div>&nbsp;</div>
        <!----------------->
        <div class="col-12 texto-rojo" align="center">
          <h4><strong>Tr&aacute;mite</strong></h4>
        </div>
        <div>&nbsp;</div>
        <i class="bi bi-1-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Solicitar informaci&oacute;n:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">Acudir a la Secretar&iacute;a Acad&eacute;mica de la divisi&oacute;n correspondiente para conocer los lineamientos espec&iacute;ficos. </div>
        <div>&nbsp;</div>
        <i class="bi bi-2-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Iniciar el tr&aacute;mite:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">Entregar la documentaci&oacute;n y seguir las indicaciones establecidas por la divisi&oacute;n. </div>
        <div>&nbsp;</div>
        <i class="bi bi-3-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Esperar resoluci&oacute;n:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">Aguardar la evaluaci&oacute;n y respuesta oficial de la comisi&oacute;n acad&eacute;mica divisional. </div>
        <div>&nbsp;</div>
        <i class="bi bi-4-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Continuar el proceso:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">Si la solicitud procede, consultar el apartado de Titulaci&oacute;n / Licenciatura para finalizar los estudios.</div>
        <!----------------->
        <div>&nbsp;</div>
        <hr class="my-4">
        <div>&nbsp;</div>
        <!----------------->
        <div class="col-12 texto-rojo" align="center">
          <h4><strong>Contactos</strong></h4>
        </div>
        <div>&nbsp;</div>
        <ul>
          <li><strong>CBI: </strong>
            <div>&nbsp;</div>
            <div class="text-balance ms-12"> <strong>Lic. Mar&iacute;a Guadalupe Alamilla Pi&ntilde;a</strong></br>
              Correo electr&oacute;nico: <a href="mailto:mgap@azc.uam.mx" style="color: crimson;" target="_blank" rel="noopener noreferrer">mgap@azc.uam.mx</a> </br>
              Tel&eacute;fono: <a href="tel:(52) 55-5318-9371" style="color: crimson;">55-5318-9371</a></br>
              Edificio: HP, primer piso. </div>
            <div>&nbsp;</div>
          </li>
          <li><strong>CSH:</strong>
            <div>&nbsp;</div>
            <div class="text-balance ms-12"> <strong>Lic. Dulce Magdalena Aguilar Guti&eacute;rrez</strong></br>
              Correo electr&oacute;nico: <a href="mailto:tramitesescolaresdcsh@azc.uam.mx" style="color: crimson;" target="_blank" rel="noopener noreferrer">tramitesescolaresdcsh@azc.uam.mx</a> </br>
              Tel&eacute;fono: <a href="tel:(52) 55-5318-9104" style="color: crimson;">55-5318-9104</a></br>
              Edificio: H, primer piso. </div>
            <div>&nbsp;</div>
          </li>
          <li><strong>CAD: </strong>
            <div>&nbsp;</div>
            <div class="text-balance ms-12"> <strong>Ing. Mar&iacute;a Elena Gabriela Moreno Bautista </strong></br>
              Correo electr&oacute;nico: <a href="mailto:mmb@azc.uam.mx" style="color: crimson;" target="_blank" rel="noopener noreferrer">mmb@azc.uam.mx</a> </br>
              Tel&eacute;fono: <a href="tel:(52) 55-5318-9560" style="color: crimson;">55-5318-9560</a></br>
              Edificio: H, planta baja. </div>
          </li>
        </ul>
        <!----------------->
        <div>&nbsp;</div>
        <hr class="my-4">
        <div>&nbsp;</div>
        <!----------------->
        <div class="col-12 texto-rojo" align="center">
          <h4><strong>Normativa</strong></h4>
        </div>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">Reforma relacionada con la autorizaci&oacute;n para concluir los cr&eacute;ditos de licenciatura por experiencia laboral.
          <div>&nbsp;</div>
          <a class="btn-solid theme-primary btn-lg" role="button" href="https://www.uam.mx/legislacion/index.html#:~:text=Reglamento%20de%20Estudios%20Superiores" target="_blank" rel="noopener noreferrer">Reglamento de Estudios Superiores</a> </div>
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
          <div class="col-12 texto-rojo">Legislaci&oacute;n</div>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="https://www.uam.mx/legislacion/index.html#:~:text=Reglamento%20de%20Estudios%20Superiores" target="_blank" rel="noopener noreferrer">Reglamento de Estudios</a>
          <div>&nbsp;</div>
          <hr class="my-4">
          <div class="col-12 texto-rojo">Contactos</div>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-danger btn-lg" style="background-color: #CD032E; border-color: #CD032E;" role="button" href="mailto:magp@azc.uam.mx" target="_blank" rel="noopener noreferrer">CBI</a>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-warning btn-lg" role="button" href="mailto:tramitesescolaresdcsh@azc.uam.mx" target="_blank" rel="noopener noreferrer">CSH</a>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-accent btn-lg" role="button" href="mailto:mmb@azc.uam.mx" target="_blank" rel="noopener noreferrer">CAD</a>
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