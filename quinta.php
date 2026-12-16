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
            <li class="breadcrumb-item" aria-current="page"> <a class="breadcrumb-link active" href="#">Quinta oportunidad</a> </li>
          </ol>
        </nav>
      </div>
      <!----------------->
      <div>&nbsp;</div>
      <hr class="my-4">
      <div>&nbsp;</div>
      <!----------------->
      <h3 class="pb-4 mb-4 subtitulo-rojo"> Quinta Oportunidad </h3>
      <article class="blog-post"> 
        <!------------------------------->
        <div>&nbsp;</div>
        <p>El alumnado de licenciatura tendr&aacute; derecho a solicitar a la persona titular de la Direcci&oacute;n de Divisi&oacute;n correspondiente la integraci&oacute;n de un jurado evaluador cuando curse la quinta oportunidad para acreditar una misma Unidad de Enseñanza-Aprendizaje (UEA).</p>
        <p>&nbsp;</p>
        <p>La integraci&oacute;n y evaluaci&oacute;n del jurado se sujetar&aacute; a las siguientes disposiciones:</p>
        <div>&nbsp;</div>
        <i class="bi bi-1-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Requisitos de la solicitud:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">Deber&aacute; presentarse durante la d&eacute;cima semana del trimestre lectivo.</div>
        <div>&nbsp;</div>
        <i class="bi bi-2-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Conformaci&oacute;n del jurado:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">Estar&aacute; integrado por tres personas del personal acad&eacute;mico del &aacute;rea de conocimiento respectiva, designadas por la persona titular de la Direcci&oacute;n de Divisi&oacute;n dentro de los cinco d&iacute;as h&aacute;biles siguientes a la recepci&oacute;n de la solicitud. </div>
        <div>&nbsp;</div>
        <i class="bi bi-3-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Inscripci&oacute;n:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">Para realizar la inscripci&oacute;n de alguna evaluaci&oacute;n en quinta oportunidad, deber&aacute; acudir a la Secci&oacute;n de An&aacute;lisis y Programaci&oacute;n Escolar de la Coordinaci&oacute;n de Sistemas Escolares para firmar la responsiva correspondiente.</div>
        <div>&nbsp;</div>
        <i class="bi bi-4-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Periodo de aplicaci&oacute;n:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">Las evaluaciones se realizar&aacute;n dentro de los periodos establecidos en el calendario escolar para los ex&aacute;menes globales o de recuperaci&oacute;n.</div>
        <div>&nbsp;</div>
        <i class="bi bi-5-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Calificaci&oacute;n:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">El jurado evaluar&aacute; y emitir&aacute; la calificaci&oacute;n por mayor&iacute;a de votos dentro de los tres d&iacute;as h&aacute;biles siguientes a la aplicaci&oacute;n de la evaluaci&oacute;n.
          <div>&nbsp;</div>
          <i class="bi bi-circle-fill fg-danger" style="font-size: 1rem;"></i>&emsp;<strong>Nota importante: </strong>Reprobar una UEA en quinta oportunidad es causa de baja definitiva de la universidad. Por ello, te aconsejamos estar completamente seguro antes de inscribirla. </div>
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
        <div class="text-balance ms-12"> Art&iacute;culo 93 del Reglamento de Estudios Superiores (RES).
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="https://www.uam.mx/legislacion/index.html#:~:text=Reglamento%20de%20Estudios%20Superiores" target="_blank" rel="noopener noreferrer">Reglamento de Estudios Superiores</a> </div>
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
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="./guias/g_prorroga_lic.pdf" target="_blank" rel="noopener noreferrer">Historial Acad&eacute;mico</a>
          <div>&nbsp;</div>
          <hr class="my-4">
          <div class="col-12 texto-rojo">Contactos</div>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-danger btn-lg" style="background-color: #CD032E; border-color: #CD032E;" role="button" href="mailto:magp@azc.uam.mx" target="_blank" rel="noopener noreferrer">CBI</a>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-warning btn-lg" role="button" href="mailto:tramitesescolaresdcsh@azc.uam.mx" target="_blank" rel="noopener noreferrer">CSH</a>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-accent btn-lg" role="button" href="mailto:mazg@azc.uam.mx" target="_blank" rel="noopener noreferrer">CAD</a>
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