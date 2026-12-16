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
            <li class="breadcrumb-item" aria-current="page"> <a class="breadcrumb-link active" href="#">Revisi&oacute;n</a> </li>
          </ol>
        </nav>
      </div>
      <!----------------->
      <div>&nbsp;</div>
      <hr class="my-4">
      <div>&nbsp;</div>
      <!----------------->
      <h3 class="pb-4 mb-4 subtitulo-rojo"> Revisi&oacute;n de calificaci&oacute;n </h3>
      <article class="blog-post"> 
        <!------------------------------->
        <div>&nbsp;</div>
        <p>Si no est&aacute;s de acuerdo con el resultado de una evaluaci&oacute;n —y el tipo de evaluaci&oacute;n lo permite—, puedes solicitar una revisi&oacute;n formal mediante un escrito dirigido al Director de la Divisi&oacute;n correspondiente.</p>
        <div>&nbsp;</div>
        <p><strong>Costo: </strong>Sin costo.</p>
        <div>&nbsp;</div>
        <div><strong>Plazos del tr&aacute;mite (de acuerdo con el Calendario Escolar):</strong></div>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">
          <ul>
            <li><strong>Evaluaci&oacute;n Global: </strong>Hasta el &uacute;ltimo d&iacute;a de reinscripci&oacute;n del siguiente trimestre lectivo. </li>
            <div>&nbsp;</div>
            <li><strong>Evaluaci&oacute;n de Recuperaci&oacute;n: </strong>Dentro de los cinco d&iacute;as h&aacute;biles siguientes a la fecha de entrega (publicaci&oacute;n) del acta en la Coordinaci&oacute;n de Sistemas Escolares. </li>
          </ul>
          <div>&nbsp;</div>
          <a class="w-25 btn-solid theme-primary btn-lg" role="button" href="https://www.uam.mx/calendario/index.html" target="_blank" rel="noopener noreferrer">Calendario UAM</a> </div>
        <!------------------->
        <div>&nbsp;</div>
        <hr class="my-4">
        <div>&nbsp;</div>
        <!------------------->
        <div class="col-12 texto-rojo" align="center">
          <h4><strong>Procedimiento</strong></h4>
        </div>
        <div>&nbsp;</div>
        <i class="bi bi-1-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Consulta tus calificaciones:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12"> Revisa tu k&aacute;rdex en el M&oacute;dulo de Informaci&oacute;n Escolar al t&eacute;rmino de la fecha l&iacute;mite de entrega de actas.
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="https://alumnosa.uam.mx:8443/sae/" target="_blank" rel="noopener noreferrer">Modulo de Informaci&oacute;n Escolar</a> </div>
        <div>&nbsp;</div>
        <i class="bi bi-2-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Acude con tu profesor:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">Si existe inconformidad con la calificaci&oacute;n final y el docente no acepta modificarla, inicia el tr&aacute;mite formal, si acepta modificarla inicia el tr&aacute;mite de rectificaci&oacute;n de calificaci&oacute;n.
          <div>&nbsp;</div>
          <strong>Nota: </strong>En caso de que el profesor acepte el error de calificaci&oacute;n puedes iniciar la rectificaci&oacute;n de calificaci&oacute;n.
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="./rectificacion_lic.php" target="_blank" rel="noopener noreferrer">Rectificaci&oacute;n de calificaci&oacute;n</a> </div>
        <div>&nbsp;</div>
        <i class="bi bi-3-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Presenta tu solicitud:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">Entrega un escrito dirigido al Director de la Divisi&oacute;n a la que pertenece la UEA para solicitar la revisi&oacute;n de la evaluaci&oacute;n.
          <div>&nbsp;</div>
          <ul>
            <li><strong>CBI: </strong>
              <div>&nbsp;</div>
              <div class="text-balance ms-12"> <strong>Lic. Mar&iacute;a Guadalupe Alamilla Piña</strong></br>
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
              <div class="text-balance ms-12"> <strong>Lic. Tamhara Rico Hern&aacute;ndez</strong></br>
                Correo electr&oacute;nico: <a href="mailto:trh@azc.uam.mx" style="color: crimson;" target="_blank" rel="noopener noreferrer">trh@azc.uam.mx</a> </br>
                Tel&eacute;fono: <a href="tel:(52) 55-5318-9000" style="color: crimson;">55-5318-9000</a> ext. 2418</br>
                Edificio: H, planta baja. </div>
            </li>
          </ul>
        </div>
        <div>&nbsp;</div>
        <i class="bi bi-4-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Confirma la fecha de respuesta: </strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">La oficina de la Divisi&oacute;n te indicar&aacute; la fecha probable de resoluci&oacute;n. </div>
        <div>&nbsp;</div>
        <i class="bi bi-5-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Resoluci&oacute;n de la Comisi&oacute;n:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">El Director integrar&aacute; una comisi&oacute;n de tres profesores del &aacute;rea o del plan de estudios correspondiente, la cual resolver&aacute; por mayor&iacute;a de votos dentro de los 3 d&iacute;as h&aacute;biles siguientes a su integraci&oacute;n y notificar&aacute; por escrito al Director si procede rectificar la calificaci&oacute;n. </div>
        <div>&nbsp;</div>
        <i class="bi bi-6-circle fg-primary" style="font-size: 2rem;"></i>&emsp;<strong>Verifica el resultado:</strong>
        <div>&nbsp;</div>
        <div class="text-balance ms-12">En la fecha indicada, consulta nuevamente el M&oacute;dulo de Informaci&oacute;n Escolar para verificar la ratificaci&oacute;n o modificaci&oacute;n de tu calificaci&oacute;n.</div>
        <!----------------->
        <div>&nbsp;</div>
        <hr class="my-4">
        <div>&nbsp;</div>
        <!----------------->
        <div class="col-12 texto-rojo" align="center">
          <h4><strong>Normativa</strong></h4>
        </div>
        <div>&nbsp;</div>
        <div class="text-balance ms-12"> Art&iacute;culo 95 del Reglamento de Estudios Superiores (RES).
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
          <div class="col-12 texto-rojo">Calendario UAM</div>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="https://www.uam.mx/calendario/index.html" target="_blank" rel="noopener noreferrer">Calendario</a>
          <div>&nbsp;</div>
          <hr class="my-4">
          <div class="col-12 texto-rojo">Modulo de Informaci&oacute;n Escolar</div>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-primary btn-lg" role="button" href="https://alumnosa.uam.mx:8443/sae/" target="_blank" rel="noopener noreferrer">Licenciatura</a>
          <div>&nbsp;</div>
          <hr class="my-4">
          <div class="col-12 texto-rojo">Contactos</div>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-danger btn-lg" style="background-color: #CD032E; border-color: #CD032E;" role="button" href="mailto:magp@azc.uam.mx" target="_blank" rel="noopener noreferrer">CBI</a>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-warning btn-lg" role="button" href="mailto:tramitesescolaresdcsh@azc.uam.mx" target="_blank" rel="noopener noreferrer">CSH</a>
          <div>&nbsp;</div>
          <a class="w-50 btn-solid theme-accent btn-lg" role="button" href="mailto:trh@azc.uam.mx" target="_blank" rel="noopener noreferrer">CAD</a>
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